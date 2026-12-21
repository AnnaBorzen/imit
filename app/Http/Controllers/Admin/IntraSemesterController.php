<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\IntraSemesterAssessment;
use Illuminate\Http\Request;

class IntraSemesterController extends Controller
{
    public function index(){
        $intraSemesters = IntraSemesterAssessment::all();
        return view('admin.intra_semester.edit', compact('intraSemesters'));
    }

    public function update(Request $request){
        $schedule_data = $request->schedule;
        foreach ($schedule_data as $schedule) {
                IntraSemesterAssessment::updateOrCreate(
                    ['id' => $schedule['id'] ?? null],
                    [
                        'groups' => $schedule['groups'],
                        'one_certification_date_start' => $schedule['one_certification_date_start'],
                        'one_certification_date_end' => $schedule['one_certification_date_end'],
                        'two_certification_date_start' => $schedule['two_certification_date_start'],
                        'two_certification_date_end' => $schedule['two_certification_date_end'],
                        'three_certification_date_start' => $schedule['three_certification_date_start'],
                        'three_certification_date_end' => $schedule['three_certification_date_end'],
                    ]
                );
        }

        $intraSemesters = IntraSemesterAssessment::all();
        return view('admin.intra_semester.edit', compact('intraSemesters'));
    }
}
