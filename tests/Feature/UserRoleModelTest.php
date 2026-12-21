<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use ValueError;

class UserRoleModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_role_is_cast_to_the_enum_and_stored_as_a_string(): void
    {
        $user = User::factory()->create(['role' => 'redactor']);

        $this->assertInstanceOf(UserRole::class, $user->refresh()->role);
        $this->assertSame(UserRole::Redactor, $user->role);
        $this->assertDatabaseHas('users', ['id' => $user->id, 'role' => 'redactor']);

        $user->update(['role' => UserRole::Admin]);

        $this->assertSame(UserRole::Admin, $user->refresh()->role);
        $this->assertDatabaseHas('users', ['id' => $user->id, 'role' => 'admin']);
    }

    public function test_factory_defaults_to_the_author_role(): void
    {
        $this->assertSame(UserRole::Author, User::factory()->create()->role);
    }

    public function test_factory_has_a_state_for_every_role(): void
    {
        $this->assertSame(UserRole::Admin, User::factory()->admin()->create()->role);
        $this->assertSame(UserRole::Redactor, User::factory()->redactor()->create()->role);
        $this->assertSame(UserRole::Author, User::factory()->author()->create()->role);
    }

    public function test_role_helper_methods(): void
    {
        foreach (UserRole::cases() as $role) {
            $user = User::factory()->make(['role' => $role]);

            $this->assertSame($role === UserRole::Admin, $user->isAdmin(), "isAdmin() for {$role->value}");
            $this->assertSame($role === UserRole::Redactor, $user->isRedactor(), "isRedactor() for {$role->value}");
            $this->assertSame($role === UserRole::Author, $user->isAuthor(), "isAuthor() for {$role->value}");
        }
    }

    public function test_has_role_accepts_enum_and_string_values(): void
    {
        foreach (UserRole::cases() as $userRole) {
            $user = User::factory()->make(['role' => $userRole]);

            foreach (UserRole::cases() as $checkedRole) {
                $expected = $userRole === $checkedRole;

                $this->assertSame($expected, $user->hasRole($checkedRole));
                $this->assertSame($expected, $user->hasRole($checkedRole->value));
            }
        }
    }

    public function test_has_role_accepts_several_roles(): void
    {
        $redactor = User::factory()->make(['role' => UserRole::Redactor]);

        $this->assertTrue($redactor->hasRole(UserRole::Author, UserRole::Redactor));
        $this->assertTrue($redactor->hasRole('author', 'redactor'));
        $this->assertTrue($redactor->hasRole(UserRole::Admin, 'redactor'));

        $this->assertFalse($redactor->hasRole(UserRole::Admin));
        $this->assertFalse($redactor->hasRole('admin', 'author'));
        $this->assertFalse($redactor->hasRole());
    }

    public function test_has_role_rejects_unknown_role_names(): void
    {
        $admin = User::factory()->make(['role' => UserRole::Admin]);

        // опечатка в middleware role:superadmin не должна пускать администратора
        $this->assertFalse($admin->hasRole('superadmin'));
        $this->assertFalse($admin->hasRole('user'));
        $this->assertFalse($admin->hasRole(''));
    }

    public function test_has_role_returns_false_when_the_role_attribute_is_missing(): void
    {
        $user = new User();

        $this->assertFalse($user->hasRole(UserRole::Admin));
        $this->assertFalse($user->hasRole('admin'));
        $this->assertFalse($user->isAdmin());
    }

    public function test_unknown_role_value_cannot_be_assigned_to_a_user(): void
    {
        $this->expectException(ValueError::class);

        // "user" — значение по умолчанию из старой миграции, оно больше не является ролью
        User::factory()->create(['role' => 'user']);
    }
}
