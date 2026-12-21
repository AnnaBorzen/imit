<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreScheduleRequest;
use App\Http\Requests\Admin\UpdateScheduleRequest;
use App\Http\Resources\TypeScheduleResource;
use App\Models\GeneralSchedule;
use App\Models\TypeSchedule;

class ScheduleController extends Controller
{
    public function __invoke()
    {
        $schedules = GeneralSchedule::all();

        return view('admin.schedule.index', compact('schedules'));
    }

    public function createPanel(){

        return view("admin.schedule.create");
    }

    public function edit($id){
        $generalSchedule = GeneralSchedule::whereId($id)->first();
        return view('admin.schedule.edit', [
            'generalSchedule' => $generalSchedule
        ]);
    }

    public function update(UpdateScheduleRequest $request, $id)
    {
        // scheduleGeneral — JSON-строка; разбор и валидация в UpdateScheduleRequest
        $scheduleData = $request->scheduleData();

        $scheduleGeneral = GeneralSchedule::where('id', $id)->firstOrFail();

        if ($request->file('pdf_file')) {
            $scheduleGeneral->file_path = $request->file('pdf_file')->store('public/schedules');
        }

        $scheduleGeneral->name = $scheduleData->name;
        $scheduleGeneral->date_start = $scheduleData->dateStart;
        $scheduleGeneral->date_end = $scheduleData->dateEnd;
        $scheduleGeneral->type_schedule_id = $scheduleData->typeScheduleId;
        $scheduleGeneral->groups = $scheduleData->groups;
        $scheduleGeneral->save();

        return redirect()->route('admin.schedule')
            ->with('success', 'Расписание успешно обновлено');
    }

    public function store(StoreScheduleRequest $request){
        $scheduleData = $request->scheduleData();
        $path = $request->file('pdf_file')->store('public/schedules');

        GeneralSchedule::create(
            $scheduleData->toArray() + ['file_path' => $path]
        );

        return redirect()->route('admin.schedule')
            ->with('success', 'Расписание успешно добавлено');
    }

    public function getAllTypeSchedule(){
        return TypeScheduleResource::collection(TypeSchedule::all());
    }

    public function destroy($id)
    {
        $teacher = GeneralSchedule::findOrFail($id);
        $teacher->delete();

        return redirect()->route('admin.schedule')
            ->with('success', 'Расписание успешно удалено');
    }

}
