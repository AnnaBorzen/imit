<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Вход разделён по ролям: admin входит только через /login,
 * author и redactor — только через /journalIMIT/login.
 */
class RoleLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_sign_in_through_the_admin_login(): void
    {
        $admin = $this->userWithRole(UserRole::Admin);

        $this->post('/login', ['name' => $admin->name, 'password' => 'password'])
            ->assertRedirect('/admin');

        $this->assertAuthenticatedAs($admin);
        $this->get('/admin')->assertOk();
    }

    public function test_admin_cannot_sign_in_through_the_journal_login(): void
    {
        $admin = $this->userWithRole(UserRole::Admin);

        $this->post('/journalIMIT/login', ['name' => $admin->name, 'password' => 'password'])
            ->assertSessionHasErrors(['name' => 'Неверный логин или пароль']);

        $this->assertGuest();
    }

    public function test_journal_users_can_sign_in_through_the_journal_login(): void
    {
        foreach ([UserRole::Author, UserRole::Redactor] as $role) {
            $user = $this->userWithRole($role);

            $this->post('/journalIMIT/login', ['name' => $user->name, 'password' => 'password'])
                ->assertRedirect('/journal');

            $this->assertAuthenticatedAs($user);
            $this->get('/journal')->assertOk();

            auth()->logout();
        }
    }

    public function test_journal_users_cannot_sign_in_through_the_admin_login(): void
    {
        foreach ([UserRole::Author, UserRole::Redactor] as $role) {
            $user = $this->userWithRole($role);

            $this->post('/login', ['name' => $user->name, 'password' => 'password'])
                ->assertSessionHasErrors(['name' => 'Неверный логин или пароль']);

            $this->assertGuest();
        }
    }

    public function test_login_error_is_the_same_for_wrong_role_password_and_login(): void
    {
        $author = $this->userWithRole(UserRole::Author);

        // неподходящая роль
        $this->post('/login', ['name' => $author->name, 'password' => 'password'])
            ->assertSessionHasErrors(['name' => 'Неверный логин или пароль']);

        // неверный пароль
        $this->post('/login', ['name' => $author->name, 'password' => 'wrong'])
            ->assertSessionHasErrors(['name' => 'Неверный логин или пароль']);

        // несуществующий логин
        $this->post('/login', ['name' => 'nobody', 'password' => 'password'])
            ->assertSessionHasErrors(['name' => 'Неверный логин или пароль']);

        $this->assertGuest();
    }

    public function test_login_attempts_are_throttled(): void
    {
        $admin = $this->userWithRole(UserRole::Admin);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['name' => $admin->name, 'password' => 'wrong'])
                ->assertSessionHasErrors(['name' => 'Неверный логин или пароль']);
        }

        // шестая попытка блокируется даже с правильным паролем
        $this->post('/login', ['name' => $admin->name, 'password' => 'password'])
            ->assertSessionHasErrors(['name' => 'Слишком много попыток входа. Повторите через 60 сек.']);

        $this->assertGuest();
    }

    private function userWithRole(UserRole $role): User
    {
        return User::factory()->create([
            'name' => 'login-'.$role->value,
            'email' => $role->value.'@imit.local',
            'password' => 'password',
            'role' => $role,
        ]);
    }
}
