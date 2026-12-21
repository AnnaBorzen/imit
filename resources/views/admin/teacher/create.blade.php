@extends('layouts.admin')

@section('content')
<form method="post" action="{{ route('teacher.create') }}" enctype="multipart/form-data">
    @csrf
    <div class="card-body">
        <div class="form-group">
            <label for="surname">Фамилия</label>
            <input type="text" class="form-control" id="surname" placeholder="Фамилия" name="surname">
        </div>
        <div class="form-group">
            <label for="name">Имя</label>
            <input type="text" class="form-control" id="name" placeholder="Имя" name="name">
        </div>
        <div class="form-group">
            <label for="patronymic">Отчество</label>
            <input type="text" class="form-control" id="patronymic" placeholder="Отчество" name="patronymic">
        </div>
        <div class="form-group">
            <label for="post">Должность</label>
            <input type="text" class="form-control" id="post" placeholder="Должность" name="post">
        </div>
        <div class="form-group">
            <label for="phone">Номер телефона</label>
            <input type="text" class="form-control" id="phone" placeholder="Номер телефона" name="phone">
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="text" class="form-control" id="email" placeholder="Email" name="email">
        </div>
        <label for="inputGroupFile02">Фотография</label>
        <div class="input-group mb-3">
            <input type="file" class="form-control" id="inputGroupFile02" name="image" accept="image/jpeg,image/png,image/jpg,image/gif">
            <label class="input-group-text" for="inputGroupFile02">Загрузить</label>
        </div>
        <div class="mb-3">
            <label for="typeOfPublication" class="form-label">Кафедра</label>
            <select class="form-select" id="typeOfPublication" name="department">
                @foreach($departments as $department)
                    <option value="{{ $department->id }}">
                        {{ $department->name }}
                    </option>
                @endforeach
            </select>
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
    <!-- /.card-body -->

    <div class="card-footer">
        <button type="submit" class="btn btn-primary">Сохранить</button>
    </div>
</form>
@endsection
