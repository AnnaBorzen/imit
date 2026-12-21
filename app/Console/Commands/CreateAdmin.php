<?php

namespace App\Console\Commands;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CreateAdmin extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:create-admin
                            {name? : Логин администратора (по умолчанию ADMIN_LOGIN или "admin")}
                            {--email= : E-mail администратора (по умолчанию ADMIN_EMAIL или "admin@imit.local")}
                            {--password= : Пароль (по умолчанию ADMIN_PASSWORD, иначе запрашивается или генерируется)}
                            {--force : Обновить существующего администратора (сменить пароль/e-mail)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Создать администратора для панели /admin (по умолчанию — из ADMIN_* в .env)';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $name = trim((string) ($this->argument('name') ?: config('admin.default.name') ?: 'admin'));
        $email = trim((string) ($this->option('email') ?: config('admin.default.email') ?: 'admin@imit.local'));

        if ($name === '') {
            $this->error('Логин администратора не может быть пустым.');

            return self::FAILURE;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error("Некорректный e-mail: {$email}");

            return self::FAILURE;
        }

        $existingByName = User::where('name', $name)->first();
        $existingByEmail = User::where('email', $email)->first();

        if ($existingByName && $existingByName->role !== 'admin') {
            $this->error("Пользователь «{$name}» уже существует с ролью «{$existingByName->role}» и не является администратором.");

            return self::FAILURE;
        }

        if ($existingByEmail && (!$existingByName || $existingByEmail->id !== $existingByName->id)) {
            $this->error("E-mail {$email} уже принадлежит другому пользователю.");

            return self::FAILURE;
        }

        if ($existingByName && !$this->option('force')) {
            $this->warn("Администратор «{$name}» уже существует. Чтобы сменить пароль или e-mail, используйте --force.");

            return self::FAILURE;
        }

        $password = $this->resolvePassword();

        if ($password === null) {
            return self::FAILURE;
        }

        User::updateOrCreate(
            ['name' => $name],
            [
                'email' => $email,
                'password' => Hash::make($password),
                'role' => 'admin',
            ]
        );

        // legacy "admins" table, kept in sync for the Admin model (see AdminUserSeeder)
        Admin::updateOrCreate(
            ['login' => $name],
            ['password' => Hash::make($password)]
        );

        $this->info("Администратор «{$name}» " . ($existingByName ? 'обновлён' : 'создан') . " (e-mail: {$email}).");
        $this->line('Вход в панель: /login');

        return self::SUCCESS;
    }

    /**
     * Resolve the password: --password option, ADMIN_PASSWORD, interactive prompt or a generated one.
     */
    private function resolvePassword(): ?string
    {
        $password = $this->option('password') ?: config('admin.default.password');

        if ($password === null || $password === '') {
            $password = $this->askPassword();

            if ($password === null) {
                return null;
            }
        } elseif (mb_strlen($password) < 6) {
            $this->error('Пароль должен содержать минимум 6 символов.');

            return null;
        }

        if (app()->isProduction() && $password === 'password') {
            $this->error('В production запрещён демо-пароль «password» — укажите другой пароль.');

            return null;
        }

        return $password;
    }

    /**
     * Ask for the password in an interactive terminal or generate a random one otherwise.
     */
    private function askPassword(): ?string
    {
        if ($this->input->isInteractive() && defined('STDIN') && stream_isatty(STDIN)) {
            $password = (string) $this->secret('Пароль администратора (минимум 6 символов)');

            if (mb_strlen($password) < 6) {
                $this->error('Пароль должен содержать минимум 6 символов.');

                return null;
            }

            if ($password !== (string) $this->secret('Повторите пароль')) {
                $this->error('Пароли не совпадают.');

                return null;
            }

            return $password;
        }

        $password = Str::password(16);

        $this->warn('Пароль не задан — сгенерирован случайный (сохраните его, он больше не будет показан):');
        $this->line($password);

        return $password;
    }
}
