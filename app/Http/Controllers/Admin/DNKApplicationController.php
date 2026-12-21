<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DNKApplication;

class DNKApplicationController extends Controller
{
    public function index(){
        $applications = DNKApplication::all();
        return view('admin.dnk_application.list', compact('applications'));
    }

    public function show($id){
        $application = DNKApplication::with('disciplines')->whereId($id)->firstOrFail();

        return view('admin.dnk_application.show', compact('application'));
    }

}
