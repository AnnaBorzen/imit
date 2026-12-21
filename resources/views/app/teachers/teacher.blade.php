@extends('layouts.app')

@section('content')
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{route('app.main')}}">Главная</a></li>
                <li class="breadcrumb-item" aria-current="page"><a href="#">Преподователи ИМИТ</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{$teacher->surname . ' ' . $teacher->name . ' ' .$teacher->patronymic}}</li>
            </ol>
        </nav>

        <h2>
            <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="currentColor" class="bi bi-person-arms-up" viewBox="0 0 16 16">
                <path d="M8 3a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3"/>
                <path d="m5.93 6.704-.846 8.451a.768.768 0 0 0 1.523.203l.81-4.865a.59.59 0 0 1 1.165 0l.81 4.865a.768.768 0 0 0 1.523-.203l-.845-8.451A1.5 1.5 0 0 1 10.5 5.5L13 2.284a.796.796 0 0 0-1.239-.998L9.634 3.84a.7.7 0 0 1-.33.235c-.23.074-.665.176-1.304.176-.64 0-1.074-.102-1.305-.176a.7.7 0 0 1-.329-.235L4.239 1.286a.796.796 0 0 0-1.24.998l2.5 3.216c.317.316.475.758.43 1.204Z"/>
            </svg>
            {{$teacher->surname . ' ' . $teacher->name . ' ' .$teacher->patronymic}}
        </h2>

        <div>
            <div>
                {{$teacher->surname . ' ' . $teacher->name . ' ' .$teacher->patronymic}}
                <img src="{{ Storage::url($teacher->img_path) }}" alt="" width="400px">
            </div>
            <div>
                <p>Должность: {{ $teacher->post }}</p>
                <p>Ученая степень:</p>
                <p>Ученое звание:</p>
                <p>Общий стаж(лет):</p>
                <p>Стаж по специальности(лет):</p>
                <p>Контакты: {{ $teacher->phone }}</p>
                <p>Email: {{ $teacher->email }}</p>
            </div>
        </div>

    </div>
@endsection
