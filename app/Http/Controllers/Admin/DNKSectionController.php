<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreDNKSectionRequest;
use App\Http\Requests\Admin\UpdateDNKSectionRequest;
use App\Http\Resources\DNKDisciplineResource;
use App\Models\DNKDiscipline;
use App\Models\DNKSection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DNKSectionController extends Controller
{
    public function index(){
        $dnkSections = DNKSection::all();
        return view('admin.dnk_sections.list', compact('dnkSections'));
    }

   public function getAllDisciplines(){
        return DNKDisciplineResource::collection(DNKDiscipline::all());
   }

    public function store(StoreDNKSectionRequest $request){
        // section — JSON-строка; разбор и валидация в StoreDNKSectionRequest
        $sectionData = $request->sectionData();
        $path = $request->hasFile('pdf_file')
            ? $request->file('pdf_file')->store('public/dnk/schedules')
            : null;

        // раздел и его дисциплины сохраняются вместе или не сохраняются вовсе
        DB::transaction(function () use ($sectionData, $path) {
            $section = DNKSection::create(
                $sectionData->toArray() + ['file_path' => $path]
            );

            foreach($sectionData->disciplines as $discipline){
                DNKDiscipline::create(
                    $discipline->toArray() + ['dnk_section_id' => $section->id]
                );
            }
        });

        return redirect()->route('admin.dnk-section')
            ->with('success', 'Раздел успешно добавлен');
    }

    public function create(){
        return view('admin.dnk_sections.create');
    }

    public function show($id){
        $section = DNKSection::whereId($id)->with('disciplines')->first();

        return view("admin.dnk_sections.edit", [
            'section' => $section,
        ]);
    }

    public function update(UpdateDNKSectionRequest $request, $id)
    {
        $section = DNKSection::findOrFail($id);
        $sectionData = $request->sectionData();

        $newPath = null;
        if ($request->hasFile('pdf_file')) {
            if ($section->file_path && Storage::exists($section->file_path)) {
                Storage::delete($section->file_path);
            }

            $newPath = $request->file('pdf_file')->store('public/dnk/schedules');
        }

        // раздел и его дисциплины обновляются вместе: при ошибке старые дисциплины не потеряются
        DB::transaction(function () use ($section, $sectionData, $newPath) {
            $section->update(
                $sectionData->toArray() + ($newPath !== null ? ['file_path' => $newPath] : [])
            );

            DNKDiscipline::where('dnk_section_id', $section->id)->delete();

            foreach ($sectionData->disciplines as $discipline) {
                DNKDiscipline::create(
                    $discipline->toArray() + ['dnk_section_id' => $section->id]
                );
            }
        });

        return redirect()->route('admin.dnk-section')
            ->with('success', 'Раздел успешно обновлён');
    }

    public function destroy($id)
    {
        $section = DNKSection::findOrFail($id);

        DB::transaction(function () use ($section) {
            DNKDiscipline::where('dnk_section_id', $section->id)->delete();
            $section->delete();
        });

        if ($section->file_path && Storage::exists($section->file_path)) {
            Storage::delete($section->file_path);
        }

        return redirect()->route('admin.dnk-section')
            ->with('success', 'Раздел успешно удалён');
    }
}
