<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\InfoBlock;

class ApplicantController extends Controller
{
    public function index()
    {
        $info_blocks = InfoBlock::where('type', 3)->get();
        return view('app.section.applicant', compact('info_blocks'));
    }
}
