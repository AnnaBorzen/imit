<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TeacherRequest;
use App\Http\Resources\TeacherResource;
use App\Models\Department;
use App\Models\Teacher;
use Illuminate\Support\Facades\Storage;

class TeacherController extends Controller
{
    public function __invoke()
    {
        $teachers = Teacher::all();
        return view('admin.teacher.index', compact('teachers'));
    }

    public function getAll(){
        return TeacherResource::collection(Teacher::all());
    }

    public function createNew(){
        $departments = Department::all();
        return view('admin.teacher.create', compact('departments'));
    }

    public function create(TeacherRequest $request){
        // валидация — в TeacherRequest
        $validatedData = $request->validated();
        $path = null;

        // Обработка изображения
        try {
            if ($request->hasFile('image')) {
                $filename = time() . '_' . $request->file('image')->getClientOriginalName();
                $path = $request->file('image')->storeAs('public/images', $filename);
            }
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['image' => 'Ошибка загрузки изображения: '.$e->getMessage()]);
        }

        // Создание записи
        try {
            Teacher::create([
                'name' => $validatedData['name'],
                'surname' => $validatedData['surname'],
                'patronymic' => $validatedData['patronymic'],
                'post' => $validatedData['post'],
                'phone' => $validatedData['phone'] ?? null,
                'email' => $validatedData['email'] ?? null,
                'img_path' => $path,
                'departments_id' => $validatedData['department'] ?? null,
            ]);
        } catch (\Exception $e) {
            // Удаляем загруженное изображение при ошибке сохранения
            if (isset($path) && Storage::exists($path)) {
                Storage::delete($path);
            }

            return redirect()->back()
                ->withInput()
                ->withErrors(['db_error' => 'Ошибка сохранения в базу данных: '.$e->getMessage()]);
        }

        return redirect()->route('admin.teacher')
            ->with('success', 'Преподаватель успешно добавлен');
    }

    public function edit($id){
        $departments = Department::all();
        $teacher = Teacher::findOrFail($id);
        return view('admin.teacher.edit', compact('departments', 'teacher'));
    }

    public function update(TeacherRequest $request, $id){
        $validatedData = $request->validated();
        $path = null;
        $teacher = Teacher::findOrFail($id);

        // Обработка изображения
        try {
            if ($request->hasFile('image')) {
                $filename = time() . '_' . $request->file('image')->getClientOriginalName();
                $path = $request->file('image')->storeAs('public/images', $filename);
            }
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['image' => 'Ошибка загрузки изображения: '.$e->getMessage()]);
        }

        // Обновление записи
        try {
            $teacher->update([
                'name' => $validatedData['name'],
                'surname' => $validatedData['surname'],
                'patronymic' => $validatedData['patronymic'],
                'post' => $validatedData['post'],
                'phone' => $validatedData['phone'] ?? null,
                'email' => $validatedData['email'] ?? null,
                'img_path' => $path ?? $teacher->img_path,
                'departments_id' => $validatedData['department'] ?? null,
            ]);
        } catch (\Exception $e) {
            // Удаляем загруженное изображение при ошибке сохранения
            if (isset($path) && Storage::exists($path)) {
                Storage::delete($path);
            }

            return redirect()->back()
                ->withInput()
                ->withErrors(['db_error' => 'Ошибка сохранения в базу данных: '.$e->getMessage()]);
        }

        return redirect()->route('admin.teacher.edit', $teacher->id)
            ->with('success', 'Преподаватель успешно обновлен');
    }

    public function destroy($id)
    {
        $teacher = Teacher::findOrFail($id);
        $teacher->delete();

        return redirect()->route('admin.teacher')
            ->with('success', 'Преподаватель успешно удалён');
    }
}
