<?php

namespace App\Http\Controllers\Journal;

use App\Http\Controllers\Controller;
use App\Models\AcademicDegress;
use App\Models\Authors;
use App\Models\Department;
use App\Models\Position;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthorsController extends Controller
{
    public function index(){

    }

    public function show($id){

    }

    public function registration(){
        $positions = Position::all();
        $academicDegress = AcademicDegress::all();
        $departments = Department::all();
        return view('journal.authors.registration', compact('positions', 'academicDegress', 'departments'));
    }

    public function update(){
        $author = Authors::where('user_id', auth()->user()->id)->firstOrFail();
        $positions = Position::all();
        $academicDegress = AcademicDegress::all();
        $departments = Department::all();

        return view('journal.authors.edit', compact('author', 'positions', 'academicDegress', 'departments'));
    }

    /**
     * Сохранение профиля текущего автора (форма /journal/author/update).
     */
    public function edit(Request $request){
        // профиль всегда берётся по текущему пользователю, id из запроса не используется
        $author = Authors::where('user_id', auth()->id())->firstOrFail();

        $validatedData = $request->validate([
            'first_name' => 'required|max:255',
            'last_name' => 'required|max:255',
            'first_name_en' => 'required|max:255',
            'last_name_en' => 'required|max:255',
            'patronymic' => 'required|max:255',
            'department' => 'required|max:255',
            'date_of_birth' => 'required|max:255',
            'position' => 'required|max:255',
            'phone' => 'required|max:255',
            'email' => [
                'required', 'email', 'max:255',
                Rule::unique('authors', 'email')->ignore($author->id),
                Rule::unique('users', 'email')->ignore(auth()->id()),
            ],
            'academicDegres' => 'required|max:255',
        ]);

        $author->update([
            'first_name' => $validatedData['first_name'],
            'last_name' => $validatedData['last_name'],
            'first_name_en' => $validatedData['first_name_en'],
            'last_name_en' => $validatedData['last_name_en'],
            'patronymic' => $validatedData['patronymic'],
            'departament_id' => $validatedData['department'],
            'date_of_birth' => $validatedData['date_of_birth'],
            'position_id' => $validatedData['position'],
            'phone' => $validatedData['phone'],
            'email' => $validatedData['email'],
            'academic_degree_id' => $validatedData['academicDegres'],
        ]);

        // email пользователя держим синхронно с email автора
        $request->user()->update(['email' => $validatedData['email']]);

        return redirect()->route('journal.author.update')
            ->with('success', 'Данные профиля сохранены');
    }

    public function create(Request $request){
        try {
        $validatedData = $request->validate([
            'first_name' => 'required|max:255',
            'last_name'  => 'required|max:255',
            'first_name_en' => 'required|max:255',
            'last_name_en'  => 'required|max:255',
            'patronymic'  => 'required|max:255',
            'department'  => 'required|max:255',
            'date_of_birth'  => 'required|max:255',
            'position'  => 'required|max:255',
            'phone'  => 'required|max:255',
            'email' => 'required|max:255|unique:users|unique:authors',
            'academicDegres'  => 'required|max:255',
            'name' => 'required|max:255',
            'password' => 'required|min:8',
            'passwordRepeat' => 'required|same:password',
            'agreement' => 'required|accepted',
        ]);

        $user = User::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password'],),
            'role' => 'author',
        ]);

        Authors::create([
            'first_name'  => $validatedData['first_name'],
            'last_name'  => $validatedData['last_name'],
            'first_name_en' => $validatedData['first_name_en'],
            'last_name_en' => $validatedData['last_name_en'],
            'patronymic'  => $validatedData['patronymic'],
            'user_id' => $user->id,
            'departament_id' => $validatedData['department'],
            'date_of_birth' => $validatedData['date_of_birth'],
            'position_id' => $validatedData['position'],
            'phone' => $validatedData['phone'],
            'email' => $validatedData['email'],
            'academic_degree_id' => $validatedData['academicDegres'],
            'is_redactor' => false,
        ]);
            return redirect()->route('login.journal')
                ->with('success', 'Автор успешно добавлен');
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
}
