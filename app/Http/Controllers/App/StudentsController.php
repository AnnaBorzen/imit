<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\GeneralSchedule;
use App\Models\InfoBlock;
use App\Models\IntraSemesterAssessment;

class StudentsController extends Controller
{
    public function index()
    {
        $generalSchedules =  GeneralSchedule::orderBy('date_start')->get();

        $intraSemesters = IntraSemesterAssessment::all();
        $info_blocks = InfoBlock::where('type', 1)->get();

        return view('app.section.student',
            [
                'generalSchedules' => $generalSchedules,
                'intraSemesters' => $intraSemesters,
                'info_blocks' => $info_blocks,
            ]
        );
    }
}
