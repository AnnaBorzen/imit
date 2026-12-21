@extends('journal.main')

@section('content')
    <div class="container" style="text-align: center">
        <h2>Редактирование пользователя</h2>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="container mt-5 mb-3" style="text-align: left">
            <div class="row justify-content-center">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <form id="registrationForm" method="POST" action="{{ route('journal.author.edit') }}">
                                @csrf<!-- {{ csrf_field() }} -->
                                <div class="row">
                                    <div class="col-6">
                                        <div class="mb-3">
                                            <label for="first_name" class="form-label">Имя</label>
                                            <input type="text" class="form-control" id="first_name" name="first_name"
                                                   value="{{ $author->first_name }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="first_name_en" class="form-label">Имя En</label>
                                            <input type="text" class="form-control" id="first_name_en" name="first_name_en"
                                                   value="{{ $author->first_name_en }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="last_name" class="form-label">Фамилия</label>
                                            <input type="text" class="form-control" id="last_name" name="last_name"
                                                   value="{{ $author->last_name }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="last_name_en" class="form-label">Фамилия En</label>
                                            <input type="text" class="form-control" id="last_name_en" name="last_name_en"
                                                   value="{{ $author->last_name_en }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="patronymic" class="form-label">Отчество</label>
                                            <input type="text" class="form-control" id="patronymic" name="patronymic"
                                                   value="{{ $author->patronymic }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Дата рождения</label>
                                            <input  class="form-control" value="{{ $author->date_of_birth }}" type="date" name="date_of_birth" required/>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="mb-3">
                                            <label for="phone" class="form-label">Телефон</label>
                                            <input type="text" class="form-control" id="phone" name="phone"
                                                   value="{{ $author->phone }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="email" class="form-label">Email</label>
                                            <input type="email" class="form-control" id="email" aria-describedby="emailHelp" name="email"
                                                   value="{{ $author->email }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="exampleInputEmail1" class="form-label">Академическая степень</label>
                                            <select class="form-select" aria-label="Default select example" name="academicDegres" required>
                                                @foreach($academicDegress as $academicDegres)
                                                    <option value="{{$academicDegres->id}}"
                                                        {{ $author->academic_degree_id == $academicDegres->id ? 'selected' : '' }}>{{$academicDegres->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label for="exampleInputEmail1" class="form-label">Кем вы являетесь?</label>
                                            <select class="form-select" aria-label="Default select example" name="position" required>
                                                @foreach($positions as $position)
                                                    <option value="{{$position->id}}"
                                                        {{ $author->position_id == $position->id ? 'selected' : '' }}>{{$position->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label for="exampleInputEmail1" class="form-label">Кафедра</label>
                                            <select class="form-select" aria-label="Default select example" name="department" required>
                                                @foreach($departments as $department)
                                                    <option value="{{$department->id}}"
                                                        {{ $author->departament_id == $department->id ? 'selected' : '' }}>{{$department->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary m-2">Сохранить изменения</button>
                            </form>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-danger m-2">Выйти</button>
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
@endsection
