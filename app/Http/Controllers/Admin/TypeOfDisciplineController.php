<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TypeOfDiscipline;

class TypeOfDisciplineController extends Controller
{
    public function getAll(){
        return TypeOfDiscipline::all();
    }
}
