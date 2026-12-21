<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Teacher;

class TeacherController extends Controller
{
    public function index()
    {
        $search = request('search');

        $teachers = Teacher::when($search, function($query) use ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('surname', 'like', "%{$search}%")
                    ->orWhere('patronymic', 'like', "%{$search}%");
            });
        })
            ->paginate(15);

        return view('app.teachers.list', compact('teachers'));
    }

    public function show($id)
    {
        $teacher = Teacher::where('id', $id)->first();
        return view('app.teachers.teacher', compact('teacher'));
    }
}
