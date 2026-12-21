<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DNKDiscipline;
use App\Models\DNKSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DNKSectionController extends Controller
{
    public function index(){
        $dnkSections = DNKSection::all();
        return view('admin.dnk_sections.list', compact('dnkSections'));
    }

   public function getAllDisciplines(){
        return DNKDiscipline::all();
   }

    public function store(Request $request){
        $section_data = json_decode($request->section, true);
        if ($request->hasFile('pdf_file')) {
            $path = $request->file('pdf_file')->store('public/dnk/schedules');
        } else {
            $path = null;
        }
        $section = DNKSection::create(
            [
                'name' => $section_data['name'],
                'description' => $section_data['description'],
                'file_path' => $path,
            ]
        );

        foreach($section_data['disciplines'] as $discipline){
            DNKDiscipline::create(
                [
                    'name' => $discipline['name'],
                    'description' => $discipline['description'],
                    'dnk_section_id' => $section->id,
                    'class_school' => $discipline['class_school'],
                ]
            );
        }

        $dnkSections = DNKSection::all();
        return view('admin.dnk_sections.list', compact('dnkSections'));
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

    public function update(Request $request, $id)
    {
        $section = DNKSection::findOrFail($id);
        $section_data = json_decode($request->section, true);

        $section->update([
            'name' => $section_data['name'],
            'description' => $section_data['description'],
        ]);

        if ($request->hasFile('pdf_file')) {
            if ($section->file_path && Storage::exists($section->file_path)) {
                Storage::delete($section->file_path);
            }

            $path = $request->file('pdf_file')->store('public/dnk/schedules');
            $section->update(['file_path' => $path]);
        }

        DNKDiscipline::where('dnk_section_id', $id)->delete();

        foreach ($section_data['disciplines'] as $discipline) {
            DNKDiscipline::create([
                'name' => $discipline['name'],
                'description' => $discipline['description'],
                'dnk_section_id' => $section->id,
                'class_school' => $discipline['class_school'],
            ]);
        }

        $dnkSections = DNKSection::all();
        return view('admin.dnk_sections.list', compact('dnkSections'));
    }

    public function destroy($id)
    {
        $section = DNKSection::findOrFail($id);
        DNKDiscipline::where('dnk_section_id', $id)->delete();

        if ($section->file_path && Storage::exists($section->file_path)) {
            Storage::delete($section->file_path);
        }
        $section->delete();
        $dnkSections = DNKSection::all();

        return view('admin.dnk_sections.list', compact('dnkSections'));
    }
}
