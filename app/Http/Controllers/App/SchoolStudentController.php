<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\DNKDiscipline;
use App\Models\DNKSchedule;
use App\Models\DNKSection;
use App\Models\InfoBlock;

class SchoolStudentController extends Controller
{
    public function index()
    {
        $sections = DNKSection::with('disciplines')->get();
        $schedule = DNKSchedule::select('id', 'auditory', 'time_start', 'discipline_id', 'weekday')
            ->orderBy('weekday')
            ->orderBy('time_start')
            ->get()
            ->groupBy('weekday')
            ->map(function ($items, $weekday) {
                return [
                    'weekday' => $weekday,
                    'items' => $items->toArray()
                ];
            })
            ->values()
            ->toArray();

        foreach ($schedule as &$day) { //передача по ссылке
            foreach ($day['items'] as &$item) {
                $discipline = DNKDiscipline::find($item['discipline_id']);
                $item['discipline_name'] = $discipline ? $discipline->name : 'Не указано';
            }
            unset($item);
        }
        unset($day);

        $info_blocks = InfoBlock::where('type', 2)->get();

        return view('app.section.school-student', compact('sections', 'schedule', 'info_blocks'));
    }
}
