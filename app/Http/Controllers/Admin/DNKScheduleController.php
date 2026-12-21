<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateDNKScheduleRequest;
use App\Models\DNKSchedule;
use Illuminate\Support\Facades\DB;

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

    public function update(UpdateDNKScheduleRequest $request){
        // schedule() возвращает типизированные DTO уже провалидированного расписания
        DB::transaction(function () use ($request) {
            foreach ($request->schedule() as $day) {
                foreach ($day->items as $item) {
                    DNKSchedule::updateOrCreate(
                        ['id' => $item->id],
                        $item->toArray()
                    );
                }
            }
        });

        // имя маршрута — admin.dnk-schedule (через дефис, как в routes/web.php)
        return redirect()->route('admin.dnk-schedule')
            ->with('success', 'Расписание успешно сохранено');
    }
}
