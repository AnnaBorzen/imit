<?php

namespace Database\Seeders;

use App\Models\Articl;
use App\Models\DNKApplication;
use App\Models\DNKApplicationToDiscipline;
use App\Models\DNKDiscipline;
use App\Models\DNKSchedule;
use App\Models\DNKSection;
use App\Models\DocumentsVk;
use App\Models\Gallery;
use App\Models\GeneralSchedule;
use App\Models\GroupVk;
use App\Models\Image;
use App\Models\InfoBlock;
use App\Models\IntraSemesterAssessment;
use App\Models\News;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Demo content for local development: teachers, DNK section, info blocks,
 * intra-semester assessment, news, journal articles and PDF schedules.
 *
 * Demo PDF files and the placeholder teacher photo are generated in
 * storage/app/public so the seeder works on a clean clone.
 */
class DemoContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedDemoFiles();
        $this->seedTeachers();
        $this->seedDnk();
        $this->seedInfoBlocks();
        $this->seedIntraSemesterAssessment();
        $this->seedNews();
        $this->seedArticles();
        $this->seedGeneralSchedule();
    }

    /**
     * Minimal valid PDF used as placeholder for schedules and articles.
     */
    private function demoPdf(): string
    {
        return "%PDF-1.4\n"
            ."1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj\n"
            ."2 0 obj<</Type/Pages/Kids[3 0 R]/Count 1>>endobj\n"
            ."3 0 obj<</Type/Page/Parent 2 0 R/MediaBox[0 0 300 144]>>endobj\n"
            ."trailer<</Size 4/Root 1 0 R>>\n"
            ."%%EOF\n";
    }

    private function seedDemoFiles(): void
    {
        $pdf = $this->demoPdf();

        Storage::put('public/schedules/demo-schedule.pdf', $pdf);
        Storage::put('public/dnk/schedules/demo-dnk-schedule.pdf', $pdf);
        Storage::put('public/pdf/article/demo-article.pdf', $pdf);

        // placeholder teacher photo, copied from a tracked asset
        $photo = 'public/images/no-photo-teacher.png';
        if (! Storage::exists($photo)) {
            Storage::put($photo, file_get_contents(public_path('img/no-photo-teacher.png')));
        }
    }

    private function seedTeachers(): void
    {
        // surname, name, patronymic, post, department_id, e-mail login
        $teachers = [
            ['Воронин', 'Алексей', 'Фёдорович', 'Заведующий кафедрой', 2, 'voronin'],
            ['Семёнова', 'Мария', 'Ивановна', 'Доцент', 2, 'semenova'],
            ['Хоперсков', 'Сергей', 'Анатольевич', 'Заведующий кафедрой', 3, 'khoperskov'],
            ['Кузнецова', 'Ольга', 'Павловна', 'Старший преподаватель', 3, 'kuznetsova'],
            ['Клячин', 'Александр', 'Александрович', 'Заведующий кафедрой', 4, 'klyachin-am'],
            ['Иванова', 'Татьяна', 'Николаевна', 'Доцент', 4, 'ivanova'],
            ['Клячин', 'Владимир', 'Александрович', 'Профессор', 5, 'klyachin-v'],
            ['Соколов', 'Дмитрий', 'Викторович', 'Ассистент', 5, 'sokolov'],
            ['Морозова', 'Елена', 'Дмитриевна', 'Доцент', 5, 'morozova'],
            ['Якимец', 'Алексей', 'Константинович', 'Заведующий кафедрой', 6, 'yakimets'],
            ['Волкова', 'Наталья', 'Андреевна', 'Доцент', 6, 'volkova'],
            ['Михайлова', 'Мария', 'Юрьевна', 'Заведующий кафедрой', 7, 'mikhailova'],
            ['Лебедев', 'Игорь', 'Сергеевич', 'Старший преподаватель', 7, 'lebedev'],
        ];

        foreach ($teachers as [$surname, $name, $patronymic, $post, $departmentId, $login]) {
            $email = $login.'@imit.local';

            Teacher::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'surname' => $surname,
                    'patronymic' => $patronymic,
                    'post' => $post,
                    'phone' => '+7 (4112) 49-68-00',
                    'email' => $email,
                    'img_path' => 'public/images/no-photo-teacher.png',
                    'departments_id' => $departmentId,
                ]
            );
        }
    }

    private function seedDnk(): void
    {
        $section = DNKSection::updateOrCreate(
            ['name' => 'ДНК «Математика и информатика»'],
            [
                'description' => 'Дополнительные образовательные программы для школьников 8–11 классов',
                'file_path' => 'public/dnk/schedules/demo-dnk-schedule.pdf',
            ]
        );

        // name, class_school, description
        $disciplines = [
            ['Олимпиадная математика', '8-11', 'Подготовка к олимпиадам по математике'],
            ['Информатика и программирование', '9-11', 'Алгоритмы и структуры данных'],
            ['Программирование на Python', '8-10', 'Основы программирования на языке Python'],
        ];

        $disciplineModels = [];
        foreach ($disciplines as [$name, $classSchool, $description]) {
            $disciplineModels[] = DNKDiscipline::updateOrCreate(
                ['name' => $name, 'dnk_section_id' => $section->id],
                [
                    'description' => $description,
                    'class_school' => $classSchool,
                ]
            );
        }

        // weekday, time_start, auditory, discipline index
        $schedule = [
            [1, '16:00:00', 'А-101', 0],
            [2, '16:00:00', 'А-102', 0],
            [3, '16:00:00', 'А-101', 1],
            [4, '17:30:00', 'В-201', 2],
            [5, '16:00:00', 'В-201', 2],
        ];
        foreach ($schedule as [$weekday, $timeStart, $auditory, $disciplineIndex]) {
            DNKSchedule::updateOrCreate(
                [
                    'weekday' => $weekday,
                    'time_start' => $timeStart,
                    'discipline_id' => $disciplineModels[$disciplineIndex]->id,
                ],
                ['auditory' => $auditory]
            );
        }

        // demo application for the admin panel
        $application = DNKApplication::updateOrCreate(
            ['email' => 'applicant@example.com'],
            [
                'full_name' => 'Сидоров Пётр Алексеевич',
                'full_name_parent' => 'Сидорова Анна Петровна',
                'phone' => '+7 (999) 555-11-22',
                'certificate' => '№ 123456',
                'class_number' => '10',
                'school' => 'МОБУ СОШ № 1',
            ]
        );

        foreach ([0, 2] as $disciplineIndex) {
            DNKApplicationToDiscipline::updateOrCreate([
                'dnk_application_id' => $application->id,
                'dnk_discipline_id' => $disciplineModels[$disciplineIndex]->id,
            ]);
        }
    }

    private function seedInfoBlocks(): void
    {
        $blocks = [
            ['type' => 1, 'color' => 3, 'text' => 'Расписание занятий обновляется каждый понедельник.'],
            ['type' => 1, 'color' => 2, 'text' => 'Внутрисеместровые аттестации пройдут по графику ниже.'],
            ['type' => 2, 'color' => 3, 'text' => 'Запись на дополнительные образовательные программы открыта до 1 сентября.'],
            ['type' => 3, 'color' => 1, 'text' => 'Приём документов: г. Якутск, ул. Кулаковского, 48, каб. 101.'],
        ];

        foreach ($blocks as $block) {
            InfoBlock::updateOrCreate(
                ['type' => $block['type'], 'text' => $block['text']],
                ['color' => $block['color'], 'active' => true]
            );
        }
    }

    private function seedIntraSemesterAssessment(): void
    {
        $rows = [
            [
                'groups' => '1 курс',
                'one_certification_date_start' => '2026-03-02',
                'one_certification_date_end' => '2026-03-07',
                'two_certification_date_start' => '2026-04-06',
                'two_certification_date_end' => '2026-04-11',
                'three_certification_date_start' => '2026-05-04',
                'three_certification_date_end' => '2026-05-09',
            ],
            [
                'groups' => '2-4 курс',
                'one_certification_date_start' => '2026-03-09',
                'one_certification_date_end' => '2026-03-14',
                'two_certification_date_start' => '2026-04-13',
                'two_certification_date_end' => '2026-04-18',
                'three_certification_date_start' => '2026-05-11',
                'three_certification_date_end' => '2026-05-16',
            ],
        ];

        foreach ($rows as $row) {
            IntraSemesterAssessment::updateOrCreate(['groups' => $row['groups']], $row);
        }
    }

    private function seedNews(): void
    {
        $group = GroupVk::updateOrCreate(
            ['url' => 'imit_sfu'],
            ['name' => 'ИМИТ СВФУ']
        );

        GroupVk::updateOrCreate(
            ['url' => 'priem_imit'],
            ['name' => 'Приёмная комиссия ИМИТ']
        );

        $news = [
            [
                'post_vk_id' => 1001,
                'date_publish' => '2026-02-10 09:00:00',
                'views_count' => 320,
                'image' => '/img/news_students.png',
                'text' => '<p>Открыта регистрация на олимпиаду по математике и информатике для школьников 8–11 классов.</p>',
            ],
            [
                'post_vk_id' => 1002,
                'date_publish' => '2026-02-14 12:30:00',
                'views_count' => 185,
                'image' => '/img/journal_students.png',
                'text' => '<p>Вышел новый номер научного журнала ИМИТ. Статьи доступны в разделе «Журнал».</p>',
            ],
            [
                'post_vk_id' => 1003,
                'date_publish' => '2026-02-18 15:45:00',
                'views_count' => 97,
                'image' => '/img/news.png',
                'text' => '<p>Студенты ИМИТ стали призёрами регионального этапа чемпионата по программированию.</p>',
            ],
            [
                'post_vk_id' => 1004,
                'date_publish' => '2026-02-21 10:15:00',
                'views_count' => 64,
                'image' => '/img/news_students.png',
                'text' => '<p>Открыта запись на дополнительные образовательные программы (ДНК) для школьников.</p>',
            ],
        ];

        foreach ($news as $item) {
            $gallery = Gallery::updateOrCreate(['new_id' => $item['post_vk_id']]);
            Image::updateOrCreate(['url' => $item['image']], ['gallery_id' => $gallery->id]);
            $documentsVk = DocumentsVk::updateOrCreate(['new_id' => $item['post_vk_id']]);

            News::updateOrCreate(
                ['post_vk_id' => $item['post_vk_id']],
                [
                    'date_publish' => $item['date_publish'],
                    'text' => $item['text'],
                    'views_count' => $item['views_count'],
                    'group_vk_id' => $group->id,
                    'gallery_id' => $gallery->id,
                    'doc_id' => $documentsVk->id,
                ]
            );
        }
    }

    private function seedArticles(): void
    {
        $authorId = User::where('email', 'author@imit.local')->value('id');
        $redactorId = User::where('email', 'redactor@imit.local')->value('id');

        if (! $authorId) {
            // articles need the demo author from AdminUserSeeder
            return;
        }

        $articles = [
            [
                'title_ru' => 'Прогнозирование временных рядов с помощью рекуррентных нейронных сетей',
                'title_en' => 'Time series forecasting with recurrent neural networks',
                'keywords_ru' => 'нейронные сети прогнозирование временные ряды',
                'keywords_en' => 'neural networks forecasting time series',
                'annotation_ru' => 'В работе исследуются рекуррентные нейронные сети для прогнозирования нестационарных временных рядов.',
                'annotation_en' => 'The paper studies recurrent neural networks for forecasting non-stationary time series.',
                'udc' => '519.6',
                'views_count' => 42,
                'status_id' => 2,
            ],
            [
                'title_ru' => 'Численное моделирование газовых потоков в астрофизических объектах',
                'title_en' => 'Numerical simulation of gas flows in astrophysical objects',
                'keywords_ru' => 'газовая динамика моделирование астрофизика',
                'keywords_en' => 'gas dynamics simulation astrophysics',
                'annotation_ru' => 'Представлены результаты численного моделирования газовых потоков с использованием сеточных методов.',
                'annotation_en' => 'The paper presents numerical simulation results for gas flows obtained with grid-based methods.',
                'udc' => '533.6',
                'views_count' => 27,
                'status_id' => 1,
            ],
            [
                'title_ru' => 'Алгоритмы обработки разреженных матриц большой размерности',
                'title_en' => 'Algorithms for processing large sparse matrices',
                'keywords_ru' => 'разреженные матрицы алгоритмы вычислительная линейная алгебра',
                'keywords_en' => 'sparse matrices algorithms computational linear algebra',
                'annotation_ru' => 'Рассматриваются алгоритмы хранения и умножения разреженных матриц большой размерности.',
                'annotation_en' => 'The paper considers algorithms for storing and multiplying large sparse matrices.',
                'udc' => '519.6',
                'views_count' => 15,
                'status_id' => 1,
            ],
        ];

        foreach ($articles as $article) {
            Articl::updateOrCreate(
                ['title_ru' => $article['title_ru']],
                $article + [
                    'types_of_publication_id' => 1,
                    'scientific_specialty' => '05.13.18',
                    'author_id' => $authorId,
                    'path_file' => 'public/pdf/article/demo-article.pdf',
                    'redactor_id' => $article['status_id'] === 2 ? $redactorId : null,
                ]
            );
        }
    }

    private function seedGeneralSchedule(): void
    {
        $schedules = [
            [
                'name' => 'График работы комиссий',
                'date_start' => '2026-02-16 00:00:00',
                'date_end' => '2026-02-28 23:59:59',
                'groups' => '1-4 курс',
                'type_schedule_id' => 1,
            ],
            [
                'name' => 'График пересдач',
                'date_start' => '2026-03-02 00:00:00',
                'date_end' => '2026-03-14 23:59:59',
                'groups' => '1-4 курс',
                'type_schedule_id' => 2,
            ],
            [
                'name' => 'График сессий',
                'date_start' => '2026-06-01 00:00:00',
                'date_end' => '2026-06-27 23:59:59',
                'groups' => '1-4 курс',
                'type_schedule_id' => 3,
            ],
            [
                'name' => 'Расписание занятий',
                'date_start' => '2026-02-09 00:00:00',
                'date_end' => '2026-05-30 23:59:59',
                'groups' => '1-4 курс',
                'type_schedule_id' => 4,
            ],
        ];

        foreach ($schedules as $schedule) {
            GeneralSchedule::updateOrCreate(
                ['name' => $schedule['name']],
                $schedule + [
                    'active' => true,
                    'file_path' => 'public/schedules/demo-schedule.pdf',
                    'isFile' => true,
                ]
            );
        }
    }
}
