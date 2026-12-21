<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GeneralSchedule;
use App\Models\TypeSchedule;
use Illuminate\Http\Request;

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

    public function update($id, Request $request)
    {
        $scheduleGeneralData = json_decode($request->scheduleGeneral, true);

        $scheduleGenerateId = $id;

        if ($request->file('pdf_file')){
            $path = $request->file('pdf_file')->store('public/schedules');
        }

        $scheduleGeneral = GeneralSchedule::where('id', $scheduleGenerateId)->firstOrFail();
        $scheduleGeneral->file_path = $path ?? $scheduleGeneral->file_path;
        $scheduleGeneral->name = $scheduleGeneralData['name'];
        $scheduleGeneral->date_start = $scheduleGeneralData['date_start'];
        $scheduleGeneral->date_end = $scheduleGeneralData['date_end'];
        $scheduleGeneral->type_schedule_id = $scheduleGeneralData['type_schedule_id'];
        $scheduleGeneral->groups = $scheduleGeneralData['groups'];
        $scheduleGeneral->save();

        return redirect()->route('admin.schedule')
            ->with('success', 'Расписание успешно обновлено');
    }

    public function store(Request $request){
        $request->validate([
            'scheduleGeneral' => 'required|json',
            'pdf_file' => 'required|mimes:pdf|max:2048',
        ]);
        $scheduleGeneral = $request->input('scheduleGeneral');
        $scheduleGeneral = json_decode($scheduleGeneral, true);
        $path = $request->file('pdf_file')->store('public/schedules');

        GeneralSchedule::create(
            [
                'name' => $scheduleGeneral['name'],
                'date_start' => $scheduleGeneral['date_start'],
                'date_end' => $scheduleGeneral['date_end'],
                'file_path' => $path,
                'type_schedule_id' => $scheduleGeneral['type_schedule_id'],
                'groups' => $scheduleGeneral['groups'],
            ]
        );

        return redirect()->route('admin.schedule')
            ->with('success', 'Расписание успешно добавлено');
    }

    public function getAllTypeSchedule(){
        return TypeSchedule::all();
    }

    public function destroy($id)
    {
        $teacher = GeneralSchedule::findOrFail($id);
        $teacher->delete();

        return redirect()->route('admin.schedule')
            ->with('success', 'Расписание успешно удалено');
    }

}
