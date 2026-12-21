<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SeedersTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_populates_reference_data_and_demo_content(): void
    {
        Storage::fake();

        $this->seed();

        // reference data, IDs are hardcoded in routes and views
        $this->assertDatabaseCount('departments', 7);
        $this->assertDatabaseHas('departments', ['id' => 2]);
        $this->assertDatabaseHas('departments', ['id' => 7]);
        $this->assertDatabaseHas('type_schedule', ['id' => 4]);
        $this->assertDatabaseHas('journal_status', ['id' => 1]);
        $this->assertDatabaseCount('positions', 7);
        $this->assertDatabaseCount('academic_degress', 6);

        // demo accounts
        $this->assertDatabaseHas('users', ['email' => 'admin@imit.local', 'role' => 'admin']);
        $this->assertDatabaseHas('users', ['email' => 'author@imit.local', 'role' => 'author']);
        $this->assertDatabaseHas('users', ['email' => 'redactor@imit.local', 'role' => 'redactor']);
        $this->assertDatabaseHas('admins', ['login' => 'admin']);
        $this->assertDatabaseCount('authors', 2);

        // demo content
        $this->assertDatabaseCount('teacher', 13);
        $this->assertDatabaseCount('articles', 3);
        $this->assertDatabaseCount('news', 4);
        $this->assertDatabaseCount('info_block', 4);
        $this->assertDatabaseCount('intra_semester_assessment', 2);
        $this->assertDatabaseCount('dnk_section', 1);
        $this->assertDatabaseCount('dnk_discipline', 3);
        $this->assertDatabaseCount('dnk_schedule', 5);
        $this->assertDatabaseCount('general_schedule', 4);

        // demo files are generated in storage/app/public
        Storage::assertExists('public/schedules/demo-schedule.pdf');
        Storage::assertExists('public/pdf/article/demo-article.pdf');
        Storage::assertExists('public/images/no-photo-teacher.png');
    }

    public function test_seeders_can_be_run_twice_without_duplicates(): void
    {
        Storage::fake();

        $this->seed();
        $this->seed();

        $this->assertDatabaseCount('departments', 7);
        $this->assertDatabaseCount('teacher', 13);
        $this->assertDatabaseCount('news', 4);
        $this->assertDatabaseCount('articles', 3);
        $this->assertDatabaseCount('dnk_discipline', 3);
        $this->assertDatabaseCount('dnk_schedule', 5);
        $this->assertDatabaseCount('general_schedule', 4);
        $this->assertDatabaseCount('users', 3);
    }
}
