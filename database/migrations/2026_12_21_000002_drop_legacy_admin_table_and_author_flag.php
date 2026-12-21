<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Этап 2: чистка legacy-аутентификации.
 *
 * - таблица admins больше не нужна: администратор — это users с ролью admin
 *   (guard admin, провайдер admins и модель Admin удалены);
 * - authors.is_redactor дублировал роль пользователя и не использовался в коде:
 *   редактор определяется по users.role.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('admins');

        Schema::table('authors', function (Blueprint $table) {
            $table->dropColumn('is_redactor');
        });
    }

    public function down(): void
    {
        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->string('login')->unique();
            $table->string('password')->unique();
            $table->timestamps();
        });

        Schema::table('authors', function (Blueprint $table) {
            $table->boolean('is_redactor')->default(false);
        });
    }
};
