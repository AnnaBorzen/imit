<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Матрица доступа: admin — только /admin, author — /journal без списка всех статей,
 * redactor — весь кабинет журнала. Чужая зона закрыта и для уже вошедших.
 */
class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_login_page_of_the_area(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/journal')->assertRedirect('/journalIMIT/login');
        $this->get('/journal/all')->assertRedirect('/journalIMIT/login');
    }

    public function test_admin_can_only_use_the_admin_panel(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($admin)->get('/journal')->assertForbidden();
        $this->actingAs($admin)->get('/journal/all')->assertForbidden();
    }

    public function test_author_can_only_use_the_own_journal_cabinet(): void
    {
        $author = User::factory()->author()->create();

        $this->actingAs($author)->get('/admin')->assertForbidden();
        $this->actingAs($author)->get('/journal')->assertOk();
        $this->actingAs($author)->get('/journal/all')->assertForbidden();
    }

    public function test_redactor_can_use_the_whole_journal_cabinet(): void
    {
        $redactor = User::factory()->redactor()->create();

        $this->actingAs($redactor)->get('/admin')->assertForbidden();
        $this->actingAs($redactor)->get('/journal')->assertOk();
        $this->actingAs($redactor)->get('/journal/all')->assertOk();
    }

    public function test_authenticated_users_are_redirected_away_from_login_forms(): void
    {
        $admin = User::factory()->admin()->create();
        $author = User::factory()->author()->create();
        $redactor = User::factory()->redactor()->create();

        $this->actingAs($admin)->get('/login')->assertRedirect('/admin');
        $this->actingAs($admin)->get('/journalIMIT/login')->assertRedirect('/admin');

        $this->actingAs($author)->get('/login')->assertRedirect('/journal');
        $this->actingAs($author)->get('/journalIMIT/login')->assertRedirect('/journal');

        $this->actingAs($redactor)->get('/login')->assertRedirect('/journal');
        $this->actingAs($redactor)->get('/journalIMIT/login')->assertRedirect('/journal');
    }
}
