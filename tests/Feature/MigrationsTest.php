<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class MigrationsTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Tables that the application uses (several of them were missing
     * create-migrations before the schema was restored).
     */
    public function test_all_application_tables_exist(): void
    {
        $tables = [
            // framework
            'users', 'cache', 'jobs', 'failed_jobs', 'sessions',
            // reference data
            'departments', 'positions', 'academic_degress', 'discipline',
            'type_schedule', 'journal_status', 'types_of_publications',
            // content
            'teacher', 'authors', 'articles', 'info_block', 'intra_semester_assessment',
            'general_schedule', 'news', 'doc_vk', 'docs_vk', 'gallery', 'images', 'groups_vk',
            // DNK
            'dnk_section', 'dnk_discipline', 'dnk_schedule', 'dnk_application',
            'dnk_application_discipline',
            // chat
            'chat_messages',
        ];

        foreach ($tables as $table) {
            $this->assertTrue(Schema::hasTable($table), "Table [$table] is missing");
        }
    }

    /**
     * Columns referenced by models, controllers and views.
     */
    public function test_columns_used_by_the_application_exist(): void
    {
        $this->assertTrue(Schema::hasColumns('users', ['name', 'email', 'password', 'role']));

        $this->assertTrue(Schema::hasColumns('general_schedule', [
            'name', 'date_start', 'date_end', 'groups', 'type_schedule_id',
            'file_path', 'isFile', 'active',
        ]));

        $this->assertTrue(Schema::hasColumns('teacher', [
            'name', 'surname', 'patronymic', 'post', 'departments_id',
            'img_path', 'phone', 'email',
        ]));

        $this->assertTrue(Schema::hasColumns('authors', [
            'first_name', 'last_name', 'first_name_en', 'last_name_en', 'patronymic',
            'user_id', 'departament_id', 'date_of_birth', 'position_id',
            'phone', 'email', 'academic_degree_id',
        ]));

        $this->assertTrue(Schema::hasColumns('articles', [
            'title_ru', 'title_en', 'keywords_ru', 'keywords_en',
            'annotation_ru', 'annotation_en', 'udc', 'types_of_publication_id',
            'scientific_specialty', 'author_id', 'status_id', 'views_count',
            'path_file', 'redactor_id', 'created_at', 'updated_at',
        ]));

        $this->assertTrue(Schema::hasColumns('dnk_section', ['name', 'description', 'file_path']));
        $this->assertTrue(Schema::hasColumns('dnk_discipline', [
            'name', 'description', 'dnk_section_id', 'class_school',
        ]));
        $this->assertTrue(Schema::hasColumns('dnk_schedule', [
            'auditory', 'time_start', 'weekday', 'discipline_id',
        ]));
        $this->assertTrue(Schema::hasColumns('info_block', ['type', 'text', 'color', 'active']));
        $this->assertTrue(Schema::hasColumns('intra_semester_assessment', [
            'groups',
            'one_certification_date_start', 'one_certification_date_end',
            'two_certification_date_start', 'two_certification_date_end',
            'three_certification_date_start', 'three_certification_date_end',
        ]));
    }
}
