<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GeneralSchedule;

class ScheduleGeneralController extends Controller
{
    public function create(Request $request){
        $request->validate([
            'name'        => 'required|max:255',
            'date_start'  => 'required',
            'date_end'  => 'required',
        ]);

        GeneralSchedule::create([
            'date_start' => $request->input('date_start'),
            'date_end' => $request->input('date_end'),
            'name' => $request->input('name'),
            'type_schedule_id' => 1,
        ]);

        return redirect(route('admin.schedule'));
    }
}
