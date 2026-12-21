@extends('layouts.admin')

@section('content')
    <form method="post" action="{{ route('admin.teacher.update', $teacher->id) }}" enctype="multipart/form-data">
        @csrf
        <div class="card-body">
            <div class="form-group">
                <label for="name">Имя</label>
                <input type="text" class="form-control" id="name" placeholder="Имя" name="name" value="{{$teacher->name}}">
            </div>
            <div class="form-group">
                <label for="surname">Фамилия</label>
                <input type="text" class="form-control" id="surname" placeholder="Фамилия" name="surname" value="{{$teacher->surname}}">
            </div>
            <div class="form-group">
                <label for="patronymic">Отчество</label>
                <input type="text" class="form-control" id="patronymic" placeholder="Отчество" name="patronymic" value="{{$teacher->patronymic}}">
            </div>
            <div class="form-group">
                <label for="post">Должность</label>
                <input type="text" class="form-control" id="post" placeholder="Должность" name="post" value="{{$teacher->post}}">
            </div>
            <div class="form-group">
                <label for="phone">Номер телефона</label>
                <input type="text" class="form-control" id="phone" placeholder="Номер телефона" name="phone" value="{{$teacher->phone}}">
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="text" class="form-control" id="email" placeholder="Email" name="email" value="{{$teacher->email}}">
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
                        <option value="{{ $department->id }}"
                            {{ $department->id === $teacher->departments_id ? 'selected' : '' }}>
                            {{ $department->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            @if($teacher->img_path)
                <img src="{{ Storage::url($teacher->img_path) }}" alt="" width="200px">
            @endif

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
