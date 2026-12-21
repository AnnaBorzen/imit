<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\GeneralSchedule;
use App\Models\Schedule;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;

class ScheduleController extends Controller
{
    public function getAll()
    {
        $schedules = GeneralSchedule::all();
        foreach ($schedules as $schedule){
            $groups = GeneralSchedule::getGroups($schedule->id);
            $schedule->groups = collect();
            $schedule->courses = collect();
            foreach ($groups as $group){
                $schedule->groups->push($group->name);
                $schedule->courses->push($group->course);
            }
        }

        return view('app.schedule.index', compact('schedules'));
    }

    public function struct($id){
        $schedules = Schedule::with('weekday', 'time', 'group',
            'schedule_generate', 'subject', 'teacher', 'type_of_discipline')
            ->where('schedule_generate_id', $id)->get();

        $scheduleData = [];
        foreach ($schedules as $schedule) {
            $weekday = $schedule->weekday->name;
            $time = $schedule->time->start_time . '-' . $schedule->time->end_time;
            $group = $schedule->group->name;
            $teacher_name = $schedule->teacher->name;
            $teacher_surname = $schedule->teacher->surname;
            $teacher_patronymic = $schedule->teacher->patronymic;
            $teacher_post = $schedule->teacher->post;
            $subject = $schedule->subject->name;
            $type_of_discipline = $schedule->type_of_discipline->short_name;
            $auditory = $schedule->auditory;

            $dayTimeKey = $weekday . ' ' . $time;

            $scheduleData[$dayTimeKey][$group][] = [
                'teacher_name' => $teacher_name,
                'teacher_surname' =>  $teacher_surname,
                'teacher_patronymic' => $teacher_patronymic,
                'teacher_post' => $teacher_post,
                'subject' => $subject,
                'type_of_discipline' => $type_of_discipline,
                'auditory' => $auditory,
            ];
        }

        $this->sortScheduleData($scheduleData);

        return $scheduleData;

    }



    public function show($id){
        $scheduleData = $this->struct($id);

        $allGroups = [];
        foreach($scheduleData as $timeSlot => $groups) {
            foreach($groups as $group => $data) {
                $allGroups[$group] = true;
            }
        }
        $allGroups = array_keys($allGroups);

        return view('app.schedule.show', compact('scheduleData', 'allGroups', 'id'));

    }

    public function wordExport($id){
        $scheduleData = $this->struct($id);

        $allGroups = [];
        foreach($scheduleData as $timeSlot => $groups) {
            foreach($groups as $group => $data) {
                $allGroups[$group] = true;
            }
        }
        $allGroups = array_keys($allGroups);

        $phpWord = new PhpWord();
        $section = $phpWord->addSection();
        $tableStyle = array(
            'borderSize' => 6,
            'borderColor' => '999999',
        );
        $table = $section->addTable($tableStyle);

        $lastDay = null;
        $dayCount = [];
        $subjectMergeData = [];

        $table->addRow();
        $table->addCell(2000)->addText('День недели');
        $table->addCell(2000)->addText('Время');
        foreach ($allGroups as $group) {
            $table->addCell(2000)->addText($group);
        }

        foreach($scheduleData as $dayTimeKey => $groups) {
            list($day, $time) = explode(' ', $dayTimeKey, 2);
            if (!isset($dayCount[$day])) {
                $dayCount[$day] = 0;
            }
            $dayCount[$day]++;
            foreach($groups as $group => $subjects) {
                foreach($subjects as $subject) {
                    $subjectKey = $subject['auditory'] . $day . $time;
                    if (!isset($subjectMergeData[$subjectKey])) {
                        $subjectMergeData[$subjectKey] = 1;
                    } else {
                        $subjectMergeData[$subjectKey]++;
                    }
                }
            }
        }

        foreach ($scheduleData as $dayTimeKey => $groups) {
            list($day, $time) = explode(' ', $dayTimeKey, 2);
            $isNewDay = $day !== $lastDay;
            if ($isNewDay) {
                $lastDay = $day;
                $printedSubjects = [];
            }
            $table->addRow();
            if ($isNewDay) {
                $table->addCell(2000, array('vMerge' => 'restart'))->addText($day);
            } else {
                $table->addCell(null, array('vMerge' => 'continue'));
            }
            $table->addCell(2000)->addText($time);
            foreach ($allGroups as $group) {
                $subjects = $groups[$group] ?? [];
                $subject = count($subjects) > 0 ? $subjects[0] : null;
                $subjectKey = $subject ? $subject['auditory'] . $day . $time : '';
                if ($subject && $subjectMergeData[$subjectKey] > 1 && !isset($printedSubjects[$subjectKey])) {
                    $table->addCell(2000, array('gridSpan' => $subjectMergeData[$subjectKey], 'textAlignment' => 'center'))->addText(
                        $subject['subject'] . ' (' . $subject['type_of_discipline'] . '), ' .
                        $subject['teacher_post'] . ' ' . $subject['teacher_surname'] . ' ' .
                        $subject['teacher_name'] . ' ' . $subject['teacher_patronymic'] . ', ' .
                        $subject['auditory']
                    );
                    $printedSubjects[$subjectKey] = true;
                } elseif ($subject && !isset($printedSubjects[$subjectKey])) {
                    $table->addCell(2000, array('textAlignment' => 'center'))->addText(
                        $subject['subject'] . ' (' . $subject['type_of_discipline'] . '), ' .
                        $subject['teacher_post'] . ' ' . $subject['teacher_surname'] . ' ' .
                        $subject['teacher_name'] . ' ' . $subject['teacher_patronymic'] . ', ' .
                        $subject['auditory']
                    );
                } else {
                    $table->addCell(2000)->addText('');
                }
            }
        }

        $writer = IOFactory::createWriter($phpWord, 'Word2007');
        $filename = 'schedule.docx';
        $writer->save($filename);
        return response()->download($filename)->deleteFileAfterSend(true);
    }

    function sortScheduleData(&$scheduleData) {
        $dayOfWeekOrder = ['Понедельник', 'Вторник', 'Среда', 'Четверг', 'Пятница', 'Суббота', 'Воскресенье'];

        uksort($scheduleData, function ($a, $b) use ($dayOfWeekOrder) {
            list($aDay, $aTime) = explode(' ', $a);
            list($bDay, $bTime) = explode(' ', $b);

            // Сравниваем дни недели
            $dayComparison = array_search($aDay, $dayOfWeekOrder) - array_search($bDay, $dayOfWeekOrder);

            if ($dayComparison == 0) {
                // Если дни недели одинаковые, сравниваем время
                return strtotime($aTime) - strtotime($bTime);
            }

            return $dayComparison;
        });
    }


}
