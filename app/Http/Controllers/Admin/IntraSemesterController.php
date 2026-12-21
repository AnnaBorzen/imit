<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateIntraSemesterRequest;
use App\Models\IntraSemesterAssessment;
use Illuminate\Support\Facades\DB;

class IntraSemesterController extends Controller
{
    public function index(){
        $intraSemesters = IntraSemesterAssessment::all();
        return view('admin.intra_semester.edit', compact('intraSemesters'));
    }

    public function update(UpdateIntraSemesterRequest $request){
        // серия updateOrCreate — одна транзакция, чтобы не сохранить половину строк
        DB::transaction(function () use ($request) {
            foreach ($request->intraSemesters() as $item) {
                IntraSemesterAssessment::updateOrCreate(
                    ['id' => $item->id],
                    $item->toArray()
                );
            }
        });

        return redirect()->route('admin.intra-semester')
            ->with('success', 'График аттестации сохранён');
    }
}
