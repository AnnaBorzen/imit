<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Weekdays;

class WeekdaysController extends Controller
{
    public function getAll(){
        return Weekdays::all();
    }
}
