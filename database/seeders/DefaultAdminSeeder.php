<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

/**
 * Creates the default /admin administrator from ADMIN_LOGIN / ADMIN_EMAIL /
 * ADMIN_PASSWORD (see config/admin.php). No demo accounts are created, so the
 * seeder is safe to run in any environment:
 *
 *     php artisan db:seed --class=DefaultAdminSeeder --force
 *
 * Outside production the password falls back to the demo one ("password").
 * In production ADMIN_PASSWORD is mandatory.
 */
class DefaultAdminSeeder extends Seeder
{
    public function run(): void
    {
        $name = config('admin.default.name') ?: 'admin';
        $email = config('admin.default.email') ?: 'admin@imit.local';
        $password = config('admin.default.password') ?: 'password';

        if (app()->isProduction() && $password === 'password') {
            throw new RuntimeException(
                'The demo password "password" is not allowed in production: set ADMIN_PASSWORD in .env.'
            );
        }

        User::updateOrCreate(
            ['name' => $name],
            [
                'email' => $email,
                'password' => Hash::make($password),
                'role' => 'admin',
            ]
        );

        // legacy "admins" table, kept in sync for the Admin model
        Admin::updateOrCreate(
            ['login' => $name],
            ['password' => Hash::make($password)]
        );
    }
}
