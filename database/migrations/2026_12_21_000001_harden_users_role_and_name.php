<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Этап 2: модель ролей.
 *
 * - роль пользователя — одна из admin / author / redactor (старое значение
 *   по умолчанию "user" больше не используется: такие записи становятся авторами);
 * - колонка role больше не имеет значения по умолчанию — роль задаётся явно;
 * - логин (users.name) уникален: именно по нему выполняется вход.
 */
return new class extends Migration
{
    private const ROLES = ['admin', 'author', 'redactor'];

    public function up(): void
    {
        // исторические пользователи со старым значением по умолчанию "user" получают роль автора
        DB::table('users')
            ->whereNull('role')
            ->orWhereNotIn('role', self::ROLES)
            ->update(['role' => 'author']);

        Schema::table('users', function (Blueprint $table) {
            // без default: роль обязательна при создании пользователя
            $table->string('role')->change();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->unique('name');
        });

        if (DB::getDriverName() === 'mysql') {
            // страховка на уровне БД (MySQL 8.0.16+); в тестах на SQLite роль проверяет enum-каст в User
            DB::statement("ALTER TABLE `users` ADD CONSTRAINT `users_role_check` CHECK (`role` IN ('admin', 'author', 'redactor'))");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE `users` DROP CHECK `users_role_check`');
        }

        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['name']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('user')->change();
        });
    }
};
