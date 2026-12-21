<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * Every migration must have a working down() method, otherwise the schema
 * cannot be recreated with migrate:rollback / migrate.
 */
class MigrationRollbackTest extends TestCase
{
    use DatabaseMigrations;

    public function test_migrations_can_be_rolled_back_and_reapplied(): void
    {
        $this->assertTrue(Schema::hasTable('teacher'));
        $this->assertTrue(Schema::hasTable('departments'));

        $this->artisan('migrate:rollback')->assertSuccessful();

        $this->assertFalse(Schema::hasTable('teacher'));
        $this->assertFalse(Schema::hasTable('departments'));
        $this->assertFalse(Schema::hasTable('general_schedule'));

        $this->artisan('migrate')->assertSuccessful();

        $this->assertTrue(Schema::hasTable('teacher'));
        $this->assertTrue(Schema::hasTable('departments'));
        $this->assertTrue(Schema::hasColumns('dnk_section', ['file_path']));
        $this->assertTrue(Schema::hasColumns('dnk_discipline', ['class_school']));
        $this->assertTrue(Schema::hasColumns('articles', ['created_at']));
    }
}
