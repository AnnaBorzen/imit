<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Authors;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Demo accounts. The password is the same for every account: "password".
 *
 * - admin    — /admin panel (users.role = admin)
 * - author   — /journalIMIT author cabinet (users.role = author)
 * - redactor — /journalIMIT redactor cabinet (users.role = redactor)
 */
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@imit.local'],
            [
                'name' => 'admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // legacy "admins" table, kept in sync for the Admin model
        Admin::updateOrCreate(
            ['login' => 'admin'],
            ['password' => Hash::make('password')]
        );

        $author = User::updateOrCreate(
            ['email' => 'author@imit.local'],
            [
                'name' => 'author',
                'password' => Hash::make('password'),
                'role' => 'author',
            ]
        );

        $redactor = User::updateOrCreate(
            ['email' => 'redactor@imit.local'],
            [
                'name' => 'redactor',
                'password' => Hash::make('password'),
                'role' => 'redactor',
            ]
        );

        // the author profile is required by the journal pages
        Authors::updateOrCreate(
            ['user_id' => $author->id],
            [
                'first_name' => 'Иван',
                'last_name' => 'Петров',
                'first_name_en' => 'Ivan',
                'last_name_en' => 'Petrov',
                'patronymic' => 'Иванович',
                'departament_id' => 2,
                'date_of_birth' => '1990-05-15',
                'position_id' => 4,
                'phone' => '+7 (999) 123-45-67',
                'email' => 'author@imit.local',
                'academic_degree_id' => 1,
                'is_redactor' => false,
            ]
        );

        Authors::updateOrCreate(
            ['user_id' => $redactor->id],
            [
                'first_name' => 'Елена',
                'last_name' => 'Смирнова',
                'first_name_en' => 'Elena',
                'last_name_en' => 'Smirnova',
                'patronymic' => 'Сергеевна',
                'departament_id' => 3,
                'date_of_birth' => '1985-11-02',
                'position_id' => 5,
                'phone' => '+7 (999) 765-43-21',
                'email' => 'redactor@imit.local',
                'academic_degree_id' => 2,
                'is_redactor' => true,
            ]
        );
    }
}
