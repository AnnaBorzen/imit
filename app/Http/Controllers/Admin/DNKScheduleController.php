<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DNKSchedule;
use Illuminate\Http\Request;

class DNKScheduleController extends Controller
{
    public function index(){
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

        return view('admin.dnk_schedule.show', compact('schedule'));
    }

    public function update(Request $request){
        $schedule_data = $request->schedule;
        foreach ($schedule_data as $schedule) {
            foreach ($schedule['items'] as $item) {
                DNKSchedule::updateOrCreate(
                    ['id' => $item['id'] ?? null],
                    [
                        'auditory' => $item['auditory'],
                        'time_start' => $item['time_start'],
                        'discipline_id' => $item['discipline_id'],
                        'weekday' => $item['weekday'],
                    ]
                );
            }
        }

        return redirect()->route('admin.dnk_schedule')
            ->with('success', 'Расписание успешно добавлено');
    }
}
