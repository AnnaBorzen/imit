<?php

use App\Http\Controllers\Journal\ArticlesController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ScheduleController;
use App\Models\Teacher;

//Route::get('/', function () {
//    return view('layouts.app');
//});

//Auth::routes();


//Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/login', 'App\Http\Controllers\Admin\Auth\LoginController@index')->name('login');
Route::post('/login', 'App\Http\Controllers\Admin\Auth\LoginController@admincheck')->name('admin.login');
//Route::post('/logout', 'App\Http\Controllers\LogoutController')->name('logout');
//Route::group(['prefix' => 'admin'], function() {
//
//    Route::get('/', function () {
//        return view('layouts.admin');
//    });
//
//})->middleware(['admin']);

Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', function () {
        return view('layouts.admin');
    });

    Route::get('/schedule', 'App\Http\Controllers\Admin\ScheduleController')->name('admin.schedule');

    Route::get('/teacher', 'App\Http\Controllers\Admin\TeacherController')->name('admin.teacher');
    Route::get('/teachersAll', 'App\Http\Controllers\Admin\TeacherController@getAll');
    Route::get('/teacher/create', 'App\Http\Controllers\Admin\TeacherController@createNew')->name('admin.teacher.create');
    Route::post('/teacher/create', 'App\Http\Controllers\Admin\TeacherController@create')->name('teacher.create');

    Route::get('/teacher/edit/{id}', 'App\Http\Controllers\Admin\TeacherController@edit')->name('admin.teacher.edit');
    Route::post('/teacher/update/{id}', 'App\Http\Controllers\Admin\TeacherController@update')->name('admin.teacher.update');
    Route::delete('/teacher/delete/{id}', 'App\Http\Controllers\Admin\TeacherController@destroy')->name('admin.teacher.destroy');

    Route::get('/authors', 'App\Http\Controllers\Admin\AvtorController')->name('admin.author');
    Route::get('/authors/update/{id}', 'App\Http\Controllers\Admin\AvtorController@edit')->name('admin.author.edit');
    Route::post('/authors/update/{id}', 'App\Http\Controllers\Admin\AvtorController@update')->name('admin.author.update');
    Route::delete('/authors/delete/{id}', 'App\Http\Controllers\Admin\AvtorController@destroy')->name('admin.author.destroy');


    Route::get('/schedule/create', 'App\Http\Controllers\Admin\ScheduleController@createPanel')->name('admin.schedule.create');
    Route::get('/schedule/edit/{id}', 'App\Http\Controllers\Admin\ScheduleController@edit')->name('admin.schedule.edit');
    Route::delete('/teacher/delete/{id}', 'App\Http\Controllers\Admin\ScheduleController@destroy')->name('admin.schedule.destroy');

    Route::post('/logout', 'App\Http\Controllers\Admin\Auth\LoginController@logout')->name('logout')
        ->middleware('clear_cookies');

    //ДНК
    Route::get('/dnk-application', 'App\Http\Controllers\Admin\DNKApplicationController@index')->name('admin.dnk-application');
    Route::get('/dnk-application/{id}', 'App\Http\Controllers\Admin\DNKApplicationController@show')->name('admin.dnk-application.show');

    Route::get('/dnk-section/create', 'App\Http\Controllers\Admin\DNKSectionController@create')->name('admin.dnk-section.create');
    Route::get('/dnk-section', 'App\Http\Controllers\Admin\DNKSectionController@index')->name('admin.dnk-section');
    Route::get('/dnk-section/show/{id}', 'App\Http\Controllers\Admin\DNKSectionController@show')->name('admin.dnk-section.show');
    Route::delete('/dnk-section/delete/{id}', 'App\Http\Controllers\Admin\DNKSectionController@destroy')->name('admin.dnk-sections.destroy');

    Route::get('/dnk-schedule', 'App\Http\Controllers\Admin\DNKScheduleController@index')->name('admin.dnk-schedule');

    Route::get('/intra-semester', 'App\Http\Controllers\Admin\IntraSemesterController@index')->name('admin.intra-semester');
    Route::get('/info-block', 'App\Http\Controllers\Admin\InfoBlockController@index')->name('admin.info-block');
});

//Журнал
Route::get('/journalIMIT/login', 'App\Http\Controllers\Journal\LoginController@index')->name('login.journal');
Route::post('/journalIMIT/login', 'App\Http\Controllers\Journal\LoginController@admincheck')->name('journal.login.post');

Route::get('/journalIMIT/registration', 'App\Http\Controllers\Journal\AuthorsController@registration')->name('journal.registration');
Route::post('/journalIMIT/create', 'App\Http\Controllers\Journal\AuthorsController@create')->name('journal.author.create');

//журнал
Route::get('/journalIMIT', 'App\Http\Controllers\App\JournalController@show')->name('app.journal');
Route::get('/journalIMIT/article/{id}', 'App\Http\Controllers\App\JournalController@showArticle')->name('app.journal.article');

Route::prefix('journal')->middleware(['authorOrRedactor'])->group(function () {
    Route::get('/', 'App\Http\Controllers\Journal\ArticlesController@list')->name('journal.list');

    Route::get('/store', 'App\Http\Controllers\Journal\ArticlesController@store')->name('journal.store');
    Route::post('/create', 'App\Http\Controllers\Journal\ArticlesController@create')->name('journal.articles.create');
    Route::get('/edit/{id}', 'App\Http\Controllers\Journal\ArticlesController@edit')->name('journal.articles.edit');
    Route::put('/update/{id}', 'App\Http\Controllers\Journal\ArticlesController@update')->name('journal.articles.update');
    Route::get('/all', 'App\Http\Controllers\Journal\ArticlesController@listAll')->name('journal.articles.index');

    Route::post('/author/edit/redactor/{id}', 'App\Http\Controllers\Journal\ArticlesController@editRedactor')->name('journal.articles.update.redactor');

    Route::get('/author/update', 'App\Http\Controllers\Journal\AuthorsController@update')->name('journal.author.update');
    Route::post('/author/edit', 'App\Http\Controllers\Journal\AuthorsController@edit')->name('journal.author.edit');
});

//ApiAdmin
//чат
Route::get('/message/{sender}', [ArticlesController::class, 'messages'])->middleware(['auth']);
Route::post('/messages/{sender}', [ArticlesController::class, 'messagesPost'])->middleware(['auth']);

Route::get('/', 'App\Http\Controllers\App\MainController@show')->name('app.main');
Route::get('/applicant', 'App\Http\Controllers\App\ApplicantController@index')->name('app.applicant');
Route::get('/school-student', 'App\Http\Controllers\App\SchoolStudentController@index')->name('app.schoolStudent');
Route::get('/student', 'App\Http\Controllers\App\StudentsController@index')->name('app.students');

Route::get('/teachersAll', 'App\Http\Controllers\Admin\TeacherController@getAll');
Route::get('/disciplinesAll', 'App\Http\Controllers\Admin\DNKSectionController@getAllDisciplines');

Route::post('/dnk-section/store', 'App\Http\Controllers\Admin\DNKSectionController@store');
Route::post('/dnk-section/update/{id}', 'App\Http\Controllers\Admin\DNKSectionController@update');

Route::post('/dnk_application/create', 'App\Http\Controllers\App\DNKApplicationController@store');

Route::post('/schedule/store', 'App\Http\Controllers\Admin\ScheduleController@store');
Route::post('/schedule/update/{id}', 'App\Http\Controllers\Admin\ScheduleController@update');

Route::post('/dnk-schedule/update', 'App\Http\Controllers\Admin\DNKScheduleController@update');
Route::post('/intra-semesters/update', 'App\Http\Controllers\Admin\IntraSemesterController@update');
Route::post('/info-block/update', 'App\Http\Controllers\Admin\InfoBlockController@update');

Route::get('/type_schedules', 'App\Http\Controllers\Admin\ScheduleController@getAllTypeSchedule');

//App
Route::get('/schedule', 'App\Http\Controllers\App\ScheduleController@getAll')->name('app.schedule');
Route::get('/schedule/show/{id}', 'App\Http\Controllers\App\ScheduleController@show')->name('app.schedule.show');
Route::get('/schedule/export/{id}', 'App\Http\Controllers\App\ScheduleController@wordExport')->name('app.schedule.export');

Route::get('/news', 'App\Http\Controllers\App\NewsController@show')->name('app.news');

Route::get('/teacher', 'App\Http\Controllers\App\TeacherController@index')->name('app.teachers');

Route::get('/departments/computer-science', function () {
    $teachers = Teacher::where('departments_id', 5)
        ->paginate(5);

    return view('app.departments.computer-science', [
        'teachers' => $teachers
    ]);
})->name('departments.computer-science');

Route::get('/departments/fundamental-computer-science', function () {
    $teachers = Teacher::where('departments_id', 2)
        ->paginate(5);

    return view('app.departments.fundamental-computer-science', [
        'teachers' => $teachers
    ]);
})->name('departments.fundamental-computer-science');

Route::get('/departments/information-systems', function () {
    $teachers = Teacher::where('departments_id', 3)
        ->paginate(5);

    return view('app.departments.information-systems', [
        'teachers' => $teachers
    ]);
})->name('departments.information-systems');

Route::get('/departments/mathematical-analysis', function () {
    $teachers = Teacher::where('departments_id', 4)
        ->paginate(5);

    return view('app.departments.mathematical-analysis', [
        'teachers' => $teachers
    ]);
})->name('departments.mathematical-analysis');

Route::get('/departments/radiophysicists', function () {
    $teachers = Teacher::where('departments_id', 6)
        ->paginate(5);

    return view('app.departments.radiophysicists', [
        'teachers' => $teachers
    ]);
})->name('departments.radiophysicists');

Route::get('/departments/theoretical-physics', function () {
    $teachers = Teacher::where('departments_id', 7)
        ->paginate(5);

    return view('app.departments.theoretical-physics', [
        'teachers' => $teachers
    ]);
})->name('departments.theoretical-physics');

Route::get('/contact', function () {
    return view('app.contact');
})->name('app.contact');

Route::get('/info', function () {
    return view('app.info');
})->name('app.info');

Route::get('/noc-physiscs', function () {
    return view('app.departments.noc-physiscs');
})->name('app.noc-physiscs');

Route::get('/noc-astrophysics', function () {
    return view('app.departments.noc-astrophysics');
})->name('app.noc-astrophysics');

//ДНК


