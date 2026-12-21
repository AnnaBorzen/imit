<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Dictionary tables used by the whole application.
 *
 * The rows are inserted with explicit IDs because part of the code relies on
 * hardcoded values (departments 2-7 in routes/web.php, type_schedule 1-4 in
 * resources/views/app/section/student.blade.php, journal_status 1-4 in
 * journal controllers).
 */
class ReferenceDataSeeder extends Seeder
{
    public function run(): void
    {
        // departments: IDs 2-7 are hardcoded in the department routes
        DB::table('departments')->updateOrInsert(['id' => 1], [
            'name' => 'Институт математики и информационных технологий',
        ]);
        DB::table('departments')->updateOrInsert(['id' => 2], [
            'name' => 'Кафедра фундаментальной информатики и оптимального управления',
        ]);
        DB::table('departments')->updateOrInsert(['id' => 3], [
            'name' => 'Кафедра информационных систем и компьютерного моделирования',
        ]);
        DB::table('departments')->updateOrInsert(['id' => 4], [
            'name' => 'Кафедра математического анализа и теории функций',
        ]);
        DB::table('departments')->updateOrInsert(['id' => 5], [
            'name' => 'Кафедра компьютерных наук и экспериментальной математики',
        ]);
        DB::table('departments')->updateOrInsert(['id' => 6], [
            'name' => 'Кафедра радиофизики',
        ]);
        DB::table('departments')->updateOrInsert(['id' => 7], [
            'name' => 'Кафедра теоретической физики и волновых процессов',
        ]);

        $positions = [
            1 => 'Ассистент',
            2 => 'Преподаватель',
            3 => 'Старший преподаватель',
            4 => 'Доцент',
            5 => 'Профессор',
            6 => 'Заведующий кафедрой',
            7 => 'Директор института',
        ];
        foreach ($positions as $id => $name) {
            DB::table('positions')->updateOrInsert(['id' => $id], ['name' => $name]);
        }

        // the table name keeps the legacy typo "degress"
        $academicDegress = [
            1 => 'Кандидат физико-математических наук',
            2 => 'Доктор физико-математических наук',
            3 => 'Кандидат технических наук',
            4 => 'Аспирант',
            5 => 'Магистрант',
            6 => 'Студент',
        ];
        foreach ($academicDegress as $id => $name) {
            DB::table('academic_degress')->updateOrInsert(['id' => $id], ['name' => $name]);
        }

        $disciplines = [
            1 => 'Олимпиадная математика',
            2 => 'Информатика и программирование',
            3 => 'Физика',
            4 => 'Программирование на Python',
            5 => 'Робототехника',
        ];
        foreach ($disciplines as $id => $name) {
            DB::table('discipline')->updateOrInsert(['id' => $id], ['name' => $name]);
        }

        // type_schedule: 1 - комиссии, 2 - пересдачи, 3 - сессии, 4 - расписание занятий
        $typeSchedules = [
            1 => 'График работы комиссий',
            2 => 'График пересдач',
            3 => 'График сессий',
            4 => 'Расписание занятий',
        ];
        foreach ($typeSchedules as $id => $name) {
            DB::table('type_schedule')->updateOrInsert(['id' => $id], ['name' => $name]);
        }

        $journalStatuses = [
            1 => ['name' => 'На рассмотрении', 'description' => 'Статья ожидает проверки редактором'],
            2 => ['name' => 'Принята', 'description' => 'Статья принята к публикации'],
            3 => ['name' => 'Отклонена', 'description' => 'Статья отклонена редактором'],
            4 => ['name' => 'На доработке', 'description' => 'Статья возвращена автору на доработку'],
        ];
        foreach ($journalStatuses as $id => $status) {
            DB::table('journal_status')->updateOrInsert(['id' => $id], $status);
        }

        $typesOfPublications = [
            1 => ['name' => 'Научная статья', 'description' => 'Полнотекстовая статья с результатами исследования'],
            2 => ['name' => 'Обзорная статья', 'description' => 'Обзор литературы по теме'],
            3 => ['name' => 'Краткое сообщение', 'description' => 'Короткое сообщение о промежуточных результатах'],
        ];
        foreach ($typesOfPublications as $id => $type) {
            DB::table('types_of_publications')->updateOrInsert(['id' => $id], $type);
        }
    }
}
