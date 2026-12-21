<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * Проверяет миграции этапа 2 на данных «как в старой базе»:
 * пользователи со значением role = "user" после миграции становятся авторами,
 * таблица admins и колонка authors.is_redactor удаляются.
 */
class RoleMigrationTest extends TestCase
{
    use DatabaseMigrations;

    public function test_legacy_users_and_tables_are_migrated(): void
    {
        // откатываем две миграции этапа 2 и возвращаем схему как в старой базе
        $this->artisan('migrate:rollback', ['--step' => 2])->assertSuccessful();

        $this->assertTrue(Schema::hasTable('admins'));
        $this->assertTrue(Schema::hasColumn('authors', 'is_redactor'));

        $now = now();

        DB::table('users')->insert([
            ['name' => 'legacy-user', 'email' => 'user@imit.local', 'password' => 'secret', 'role' => 'user', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'legacy-empty', 'email' => 'empty@imit.local', 'password' => 'secret', 'role' => '', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'legacy-admin', 'email' => 'admin@imit.local', 'password' => 'secret', 'role' => 'admin', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'legacy-author', 'email' => 'author@imit.local', 'password' => 'secret', 'role' => 'author', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'legacy-redactor', 'email' => 'redactor@imit.local', 'password' => 'secret', 'role' => 'redactor', 'created_at' => $now, 'updated_at' => $now],
        ]);

        $this->artisan('migrate')->assertSuccessful();

        // старое значение по умолчанию "user" и пустая строка становятся авторами
        $this->assertDatabaseHas('users', ['name' => 'legacy-user', 'role' => 'author']);
        $this->assertDatabaseHas('users', ['name' => 'legacy-empty', 'role' => 'author']);
        // корректные роли не тронуты
        $this->assertDatabaseHas('users', ['name' => 'legacy-admin', 'role' => 'admin']);
        $this->assertDatabaseHas('users', ['name' => 'legacy-author', 'role' => 'author']);
        $this->assertDatabaseHas('users', ['name' => 'legacy-redactor', 'role' => 'redactor']);

        // legacy-объекты удалены
        $this->assertFalse(Schema::hasTable('admins'));
        $this->assertFalse(Schema::hasColumn('authors', 'is_redactor'));
    }
}
