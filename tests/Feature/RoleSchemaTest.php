<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class RoleSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_legacy_admins_table_is_dropped(): void
    {
        $this->assertFalse(Schema::hasTable('admins'));
    }

    public function test_legacy_admin_guard_and_model_are_removed(): void
    {
        $this->assertArrayHasKey('web', config('auth.guards'));
        $this->assertArrayNotHasKey('admin', config('auth.guards'));
        $this->assertArrayNotHasKey('admins', config('auth.providers'));
        $this->assertArrayNotHasKey('admins', config('auth.passwords'));
        // проверяем файл: class_exists() полез бы в composer-classmap и упал на удалённом классе
        $this->assertFileDoesNotExist(app_path('Models/Admin.php'));
    }

    public function test_authors_table_has_no_is_redactor_flag(): void
    {
        $this->assertFalse(Schema::hasColumn('authors', 'is_redactor'));
        $this->assertTrue(Schema::hasColumns('authors', ['user_id', 'email']));
    }

    public function test_user_names_are_unique(): void
    {
        User::factory()->create(['name' => 'login']);

        $this->expectException(QueryException::class);

        User::factory()->create(['name' => 'login']);
    }

    public function test_role_must_be_set_explicitly(): void
    {
        $this->expectException(QueryException::class);

        // колонка role больше не имеет default — вставка без роли падает на NOT NULL
        DB::table('users')->insert([
            'name' => 'no-role',
            'email' => 'no-role@imit.local',
            'password' => 'secret',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_role_values_are_constrained_by_the_database(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            $this->markTestSkipped('CHECK-констрейнт добавляется только для MySQL (миграция 2026_12_21_000001).');
        }

        $this->expectException(QueryException::class);

        DB::table('users')->insert([
            'name' => 'legacy',
            'email' => 'legacy@imit.local',
            'password' => 'secret',
            'role' => 'user',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_every_allowed_role_can_be_stored(): void
    {
        foreach (UserRole::cases() as $role) {
            $user = User::factory()->create([
                'name' => 'user-'.$role->value,
                'email' => $role->value.'@imit.local',
                'role' => $role,
            ]);

            $this->assertSame($role, $user->refresh()->role);
        }

        $this->assertDatabaseCount('users', count(UserRole::cases()));
    }
}
