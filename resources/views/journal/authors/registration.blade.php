<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
@include('layouts.templates.header')

<div class="container" style="text-align: center">
    <h2>Регистрация в системе "Журнал ИМИТ"</h2>

    <div class="container mt-5 mb-3" style="text-align: left">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <form id="registrationForm" method="POST" action="{{ route('journal.author.create') }}">
                            @csrf<!-- {{ csrf_field() }} -->
                            <div class="mb-3">
                                <label for="first_name" class="form-label">Имя</label>
                                <input type="text" class="form-control" id="first_name" name="first_name"
                                       value="{{ old('first_name') }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="first_name_en" class="form-label">Имя En</label>
                                <input type="text" class="form-control" id="first_name_en" name="first_name_en"
                                       value="{{ old('first_name_en') }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="last_name" class="form-label">Фамилия</label>
                                <input type="text" class="form-control" id="last_name" name="last_name"
                                       value="{{ old('last_name') }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="last_name_en" class="form-label">Фамилия En</label>
                                <input type="text" class="form-control" id="last_name_en" name="last_name_en"
                                       value="{{ old('last_name_en') }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="patronymic" class="form-label">Отчество</label>
                                <input type="text" class="form-control" id="patronymic" name="patronymic"
                                       value="{{ old('patronymic') }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Дата рождения</label>
                                <input  class="form-control" value="{{ old('date_of_birth') }}" type="date" name="date_of_birth" required/>
                            </div>
                            <div class="mb-3">
                                <label for="phone" class="form-label">Телефон</label>
                                <input type="text" class="form-control" id="phone" name="phone"
                                       value="{{ old('phone') }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" aria-describedby="emailHelp" name="email"
                                       value="{{ old('email') }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Академическая степень</label>
                                <select class="form-select" aria-label="Default select example" name="academicDegres" required>
                                    @foreach($academicDegress as $academicDegres)
                                        <option value="{{$academicDegres->id}}">{{$academicDegres->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Кем вы являетесь?</label>
                                <select class="form-select" aria-label="Default select example" name="position" required>
                                    @foreach($positions as $position)
                                        <option value="{{$position->id}}">{{$position->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Кафедра</label>
                                <select class="form-select" aria-label="Default select example" name="department" required>
                                    @foreach($departments as $department)
                                        <option value="{{$department->id}}">{{$department->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="name" class="form-label">Логин</label>
                                <input type="text" class="form-control" id="name" name="name"
                                       value="{{ old('name') }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputPassword1" class="form-label">Пароль</label>
                                <input type="password" class="form-control" id="exampleInputPassword1" name="password" required>
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputPassword2" class="form-label">Повторите пароль</label>
                                <input type="password" class="form-control" id="exampleInputPassword1" name="passwordRepeat" required>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="true" id="checkDefault" name="agreement" required>
                                <label class="form-check-label" for="checkDefault">
                                    Даю согласие на обработку персональных данных
                                </label>
                            </div>
                            <button type="submit" class="btn btn-primary m-2">Зарегистрироваться</button>
                        </form>
                    </div>
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@include('journal.common.footer')
</body>
</html>
