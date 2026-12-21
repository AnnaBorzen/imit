<?php

namespace App\Http\Controllers\Journal;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Journal\RegisterAuthorRequest;
use App\Http\Requests\Journal\UpdateAuthorProfileRequest;
use App\Models\AcademicDegress;
use App\Models\Authors;
use App\Models\Department;
use App\Models\Position;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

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
    public function edit(UpdateAuthorProfileRequest $request){
        // профиль всегда берётся по текущему пользователю, id из запроса не используется
        $author = Authors::where('user_id', auth()->id())->firstOrFail();

        $validatedData = $request->validated();

        // профиль автора и email пользователя меняются вместе
        DB::transaction(function () use ($author, $validatedData, $request) {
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
        });

        return redirect()->route('journal.author.update')
            ->with('success', 'Данные профиля сохранены');
    }

    public function create(RegisterAuthorRequest $request){
        $validatedData = $request->validated();

        try {
            // пользователь и его профиль автора создаются вместе или не создаются вовсе
            DB::transaction(function () use ($validatedData) {
                $user = User::create([
                    'name' => $validatedData['name'],
                    'email' => $validatedData['email'],
                    'password' => Hash::make($validatedData['password']),
                    'role' => UserRole::Author,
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
                ]);
            });
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['unexpected_error' => 'Произошла непредвиденная ошибка: '.$e->getMessage()]);
        }

        return redirect()->route('login.journal')
            ->with('success', 'Автор успешно добавлен');
    }
}
