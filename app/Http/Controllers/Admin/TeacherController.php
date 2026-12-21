<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Authors;
use App\Models\Department;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TeacherController extends Controller
{
    public function __invoke()
    {
        $teachers = Teacher::all();
        return view('admin.teacher.index', compact('teachers'));
    }

    public function getAll(){
        return Teacher::all();
    }

    public function createNew(){
        $departments = Department::all();
        return view('admin.teacher.create', compact('departments'));
    }

    public function create(Request $request){
        try {
            // Валидация данных
            $validatedData = $request->validate([
                'name' => 'required|max:255',
                'surname' => 'required',
                'patronymic' => 'required',
                'post' => 'required',
                'phone' => 'nullable|nullable',
                'email' => 'string|nullable',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'department' => 'nullable',
            ]);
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
                    'departments_id' => $validatedData['department'],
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

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors($e->errors());
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['unexpected_error' => 'Произошла непредвиденная ошибка: '.$e->getMessage()]);
        }
    }

    public function edit($id){
        $departments = Department::all();
        $teacher = Teacher::findOrFail($id);
        return view('admin.teacher.edit', compact('departments', 'teacher'));
    }

    public function update(Request $request, $id){
        try {
            // Валидация данных
            $validatedData = $request->validate([
                'name' => 'required|max:255',
                'surname' => 'required',
                'patronymic' => 'required',
                'post' => 'required',
                'phone' => 'string|nullable',
                'email' => 'string|nullable',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'department' => 'nullable',
            ]);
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

            // Создание записи
            try {
                $teacher->update([
                    'name' => $validatedData['name'],
                    'surname' => $validatedData['surname'],
                    'patronymic' => $validatedData['patronymic'],
                    'post' => $validatedData['post'],
                    'phone' => $validatedData['phone'] ?? null,
                    'email' => $validatedData['email'] ?? null,
                    'img_path' => $path ?? $teacher->img_path,
                    'departments_id' => $validatedData['department'],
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

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors($e->errors());
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['unexpected_error' => 'Произошла непредвиденная ошибка: '.$e->getMessage()]);
        }
    }

    public function destroy($id)
    {
        $teacher = Teacher::findOrFail($id);
        $teacher->delete();
        $teachers = Teacher::all();

        return view('admin.teacher.index', compact('teachers'));
    }
}
