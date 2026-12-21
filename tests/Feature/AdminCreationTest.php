<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DefaultAdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Tests\TestCase;

class AdminCreationTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_creates_admin_with_explicit_credentials(): void
    {
        $this->artisan('app:create-admin', [
            'name' => 'root',
            '--email' => 'root@imit.local',
            '--password' => 'secret123',
        ])->assertExitCode(0);

        $admin = User::where('name', 'root')->first();

        $this->assertNotNull($admin);
        $this->assertSame('root@imit.local', $admin->email);
        $this->assertSame('admin', $admin->role);
        $this->assertTrue(Hash::check('secret123', $admin->password));
        $this->assertDatabaseHas('admins', ['login' => 'root']);
    }

    public function test_command_falls_back_to_config_defaults(): void
    {
        config()->set('admin.default.name', 'superadmin');
        config()->set('admin.default.email', 'superadmin@imit.local');
        config()->set('admin.default.password', 'secret123');

        $this->artisan('app:create-admin')->assertExitCode(0);

        $this->assertDatabaseHas('users', [
            'name' => 'superadmin',
            'email' => 'superadmin@imit.local',
            'role' => 'admin',
        ]);
        $this->assertTrue(Hash::check('secret123', User::where('name', 'superadmin')->value('password')));
        $this->assertDatabaseHas('admins', ['login' => 'superadmin']);
    }

    public function test_command_does_not_duplicate_existing_admin_without_force(): void
    {
        $this->createAdmin();

        $this->artisan('app:create-admin', [
            'name' => 'root',
            '--email' => 'root@imit.local',
            '--password' => 'another123',
        ])->assertExitCode(1);

        $this->assertDatabaseCount('users', 1);
        $this->assertTrue(Hash::check('secret123', User::where('name', 'root')->value('password')));

        $this->artisan('app:create-admin', [
            'name' => 'root',
            '--email' => 'root@imit.local',
            '--password' => 'another123',
            '--force' => true,
        ])->assertExitCode(0);

        $this->assertDatabaseCount('users', 1);
        $this->assertTrue(Hash::check('another123', User::where('name', 'root')->value('password')));
    }

    public function test_command_rejects_short_password(): void
    {
        $this->artisan('app:create-admin', [
            'name' => 'root',
            '--password' => '12345',
        ])->assertExitCode(1);

        $this->assertDatabaseCount('users', 0);
    }

    public function test_command_rejects_non_admin_user_with_same_login(): void
    {
        User::create([
            'name' => 'writer',
            'email' => 'writer@imit.local',
            'password' => 'secret123',
            'role' => 'author',
        ]);

        $this->artisan('app:create-admin', [
            'name' => 'writer',
            '--email' => 'writer@imit.local',
            '--password' => 'secret123',
        ])->assertExitCode(1);

        $this->assertDatabaseHas('users', ['name' => 'writer', 'role' => 'author']);
    }

    public function test_default_admin_seeder_creates_only_the_administrator(): void
    {
        config()->set('admin.default.name', 'boss');
        config()->set('admin.default.email', 'boss@imit.local');
        config()->set('admin.default.password', 'secret123');

        $this->seed(DefaultAdminSeeder::class);

        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseHas('users', [
            'name' => 'boss',
            'email' => 'boss@imit.local',
            'role' => 'admin',
        ]);
        $this->assertTrue(Hash::check('secret123', User::where('name', 'boss')->value('password')));
        $this->assertDatabaseHas('admins', ['login' => 'boss']);

        // the seeder is idempotent
        $this->seed(DefaultAdminSeeder::class);

        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseCount('admins', 1);
    }

    public function test_default_admin_seeder_refuses_demo_password_in_production(): void
    {
        config()->set('admin.default.name', 'admin');
        config()->set('admin.default.email', 'admin@imit.local');
        config()->set('admin.default.password', null);

        $this->app['env'] = 'production';

        $this->expectException(RuntimeException::class);

        // run the seeder directly: db:seed goes through the console kernel, which renders exceptions
        // into the output instead of rethrowing them
        $this->app->make(DefaultAdminSeeder::class)->run();
    }

    public function test_command_refuses_demo_password_in_production(): void
    {
        $this->app['env'] = 'production';

        $this->artisan('app:create-admin', [
            'name' => 'root',
            '--email' => 'root@imit.local',
            '--password' => 'password',
        ])->assertExitCode(1);

        $this->assertDatabaseCount('users', 0);
    }

    public function test_created_admin_can_sign_in_to_the_admin_panel(): void
    {
        $this->createAdmin();

        $this->post('/login', [
            'name' => 'root',
            'password' => 'secret123',
        ])->assertRedirect('/admin');

        $this->assertAuthenticated();
        $this->get('/admin')->assertOk();
    }

    public function test_non_admin_cannot_sign_in_to_the_admin_panel(): void
    {
        User::create([
            'name' => 'writer',
            'email' => 'writer@imit.local',
            'password' => 'secret123',
            'role' => 'author',
        ]);

        $this->post('/login', [
            'name' => 'writer',
            'password' => 'secret123',
        ])->assertSessionHasErrors('name');

        $this->assertGuest();
        $this->get('/admin')->assertRedirect('/login');
    }

    private function createAdmin(): void
    {
        $this->artisan('app:create-admin', [
            'name' => 'root',
            '--email' => 'root@imit.local',
            '--password' => 'secret123',
        ])->assertExitCode(0);
    }
}
