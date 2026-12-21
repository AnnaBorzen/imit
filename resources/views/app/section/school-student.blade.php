@extends('layouts.app')

@section('content')
    <div class="container">
        <nav aria-label="breadcrumb" style="margin-top: 30px">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{route('app.main')}}">Главная</a></li>
                <li class="breadcrumb-item active" aria-current="page">Школьнику</li>
            </ol>
        </nav>

        <h2>
            <svg xmlns="http://www.w3.org/2000/svg" width="35" height="35" fill="currentColor" class="bi bi-book" viewBox="0 0 16 16">
                <path d="M1 2.828c.885-.37 2.154-.769 3.388-.893 1.33-.134 2.458.063 3.112.752v9.746c-.935-.53-2.12-.603-3.213-.493-1.18.12-2.37.461-3.287.811zm7.5-.141c.654-.689 1.782-.886 3.112-.752 1.234.124 2.503.523 3.388.893v9.923c-.918-.35-2.107-.692-3.287-.81-1.094-.111-2.278-.039-3.213.492zM8 1.783C7.015.936 5.587.81 4.287.94c-1.514.153-3.042.672-3.994 1.105A.5.5 0 0 0 0 2.5v11a.5.5 0 0 0 .707.455c.882-.4 2.303-.881 3.68-1.02 1.409-.142 2.59.087 3.223.877a.5.5 0 0 0 .78 0c.633-.79 1.814-1.019 3.222-.877 1.378.139 2.8.62 3.681 1.02A.5.5 0 0 0 16 13.5v-11a.5.5 0 0 0-.293-.455c-.952-.433-2.48-.952-3.994-1.105C10.413.809 8.985.936 8 1.783"/>
            </svg>
            Школьнику
        </h2>

        <div class="dnk-home">
            <div>
                <p class="school-student-h school-student-h-1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="35" height="35" fill="currentColor" class="bi bi-stars" viewBox="0 0 16 16">
                        <path d="M7.657 6.247c.11-.33.576-.33.686 0l.645 1.937a2.89 2.89 0 0 0 1.829 1.828l1.936.645c.33.11.33.576 0 .686l-1.937.645a2.89 2.89 0 0 0-1.828 1.829l-.645 1.936a.361.361 0 0 1-.686 0l-.645-1.937a2.89 2.89 0 0 0-1.828-1.828l-1.937-.645a.361.361 0 0 1 0-.686l1.937-.645a2.89 2.89 0 0 0 1.828-1.828zM3.794 1.148a.217.217 0 0 1 .412 0l.387 1.162c.173.518.579.924 1.097 1.097l1.162.387a.217.217 0 0 1 0 .412l-1.162.387A1.73 1.73 0 0 0 4.593 5.69l-.387 1.162a.217.217 0 0 1-.412 0L3.407 5.69A1.73 1.73 0 0 0 2.31 4.593l-1.162-.387a.217.217 0 0 1 0-.412l1.162-.387A1.73 1.73 0 0 0 3.407 2.31zM10.863.099a.145.145 0 0 1 .274 0l.258.774c.115.346.386.617.732.732l.774.258a.145.145 0 0 1 0 .274l-.774.258a1.16 1.16 0 0 0-.732.732l-.258.774a.145.145 0 0 1-.274 0l-.258-.774a1.16 1.16 0 0 0-.732-.732L9.1 2.137a.145.145 0 0 1 0-.274l.774-.258c.346-.115.617-.386.732-.732z"/>
                    </svg>
                    <span style="color: #712cf9">Д</span>ом
                </p>
                <p class="school-student-h school-student-h-2">
                    <span style="color: #712cf9">Н</span>аучной
                </p>
                <p class="school-student-h school-student-h-3">
                    <span style="color: #712cf9">К</span>оллаборации
                </p>
                <p class="school-student-h2">им З.В. Ермольевой
                    <svg xmlns="http://www.w3.org/2000/svg" width="35" height="35" fill="currentColor" class="bi bi-stars" viewBox="0 0 16 16">
                        <path d="M7.657 6.247c.11-.33.576-.33.686 0l.645 1.937a2.89 2.89 0 0 0 1.829 1.828l1.936.645c.33.11.33.576 0 .686l-1.937.645a2.89 2.89 0 0 0-1.828 1.829l-.645 1.936a.361.361 0 0 1-.686 0l-.645-1.937a2.89 2.89 0 0 0-1.828-1.828l-1.937-.645a.361.361 0 0 1 0-.686l1.937-.645a2.89 2.89 0 0 0 1.828-1.828zM3.794 1.148a.217.217 0 0 1 .412 0l.387 1.162c.173.518.579.924 1.097 1.097l1.162.387a.217.217 0 0 1 0 .412l-1.162.387A1.73 1.73 0 0 0 4.593 5.69l-.387 1.162a.217.217 0 0 1-.412 0L3.407 5.69A1.73 1.73 0 0 0 2.31 4.593l-1.162-.387a.217.217 0 0 1 0-.412l1.162-.387A1.73 1.73 0 0 0 3.407 2.31zM10.863.099a.145.145 0 0 1 .274 0l.258.774c.115.346.386.617.732.732l.774.258a.145.145 0 0 1 0 .274l-.774.258a1.16 1.16 0 0 0-.732.732l-.258.774a.145.145 0 0 1-.274 0l-.258-.774a1.16 1.16 0 0 0-.732-.732L9.1 2.137a.145.145 0 0 1 0-.274l.774-.258c.346-.115.617-.386.732-.732z"/>
                    </svg></p>
                <p class="school-student-h2" style="color: black; font-weight: bold">
                    и <span style="color: #712cf9">М</span>алый <span style="color: #712cf9">М</span>атфак
                </p>
            </div>
            <img src="{{asset('/img/dnk-home.png')}}" alt="" style="width: 50%;">
        </div>

        <div class="dnk-home-mb">
            <div>
                <p class="school-student-h">
                    <span style="color: #712cf9">Д</span>ом
                </p>
                <p class="school-student-h">
                    <span style="color: #712cf9">Н</span>аучной
                </p>
                <p class="school-student-h">
                    <span style="color: #712cf9">К</span>оллаборации
                </p>
                <p class="school-student-h2">им З.В. Ермольевой</p>
                <p class="school-student-h2" style="color: black; font-weight: bold">
                    и <span style="color: #712cf9">М</span>алый <span style="color: #712cf9">М</span>атфак
                </p>
            </div>
            <img src="{{asset('/img/dnk-home.png')}}" alt="" style="width: 50%;">
        </div>

        <hr>

        @foreach($info_blocks as  $info_block)
            <div class="alert
            @if($info_block->color == 1)
            alert-danger
            @elseif($info_block->color == 2)
            alert-warning
            @elseif($info_block->color == 3)
            alert-info
            @endif
            d-flex align-items-center">
                @if($info_block->color == 1 || $info_block->color == 2)
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-exclamation-circle" viewBox="0 0 16 16" style="margin-right: 20px">
                        <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
                        <path d="M7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0M7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0z"/>
                    </svg>
                @elseif($info_block->color == 3)
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-info-circle-fill" viewBox="0 0 16 16" style="margin-right: 20px">
                        <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16m.93-9.412-1 4.705c-.07.34.029.533.304.533.194 0 .487-.07.686-.246l-.088.416c-.287.346-.92.598-1.465.598-.703 0-1.002-.422-.808-1.319l.738-3.468c.064-.293.006-.399-.287-.47l-.451-.081.082-.381 2.29-.287zM8 5.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2"/>
                    </svg>
                @endif
                {{$info_block->text}}
            </div>
        @endforeach

        <div class="container directions-container">
            <h2 class="text-start">Направления</h2>
            <div class="directions-grid">
                @foreach($sections as $section)
                    <div class="card course-card">
                        <img src="{{ asset('/img/card-img1.png') }}" class="card-img-top" alt="{{ $section->name }}">
                        <div class="card-body">
                            <h5 class="card-title">{{ $section->name }}</h5>
                            <p class="card-text">{{ Str::limit($section->description, 100) }}</p>
                        </div>
                        <div class="card-footer bg-transparent border-0">
                            <button class="btn btn-primary btn-bd-primary" data-bs-toggle="modal" data-bs-target="#sectionModal{{ $section->id }}">
                                Подробнее
                            </button>
                        </div>
                    </div>

                    <!-- Модальное окно для каждого направления -->
                    <div class="modal fade" id="sectionModal{{ $section->id }}" tabindex="-1" aria-labelledby="sectionModalLabel{{ $section->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="sectionModalLabel{{ $section->id }}">{{ $section->name }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div>
                                        <div class="col-md-10">
                                            <img src="{{ asset($section->image_path ?? '/img/card-img1.png') }}" class="img-fluid rounded mb-3" alt="{{ $section->name }}">
                                        </div>
                                        <div class="col-md-12">
                                            <div class="section-details">
                                                <h6>Описание программы:</h6>
                                                <p>{{ $section->description }}</p>

                                                <h6 class="mt-4">Дисциплины:</h6>
                                                <div class="disciplines-list">
                                                    @foreach($section->disciplines as $discipline)
                                                        <div class="discipline-item d-flex justify-content-between">
                                                            <div>
                                                                <div class="discipline-name">{{ $discipline->name }}</div>
                                                                <div class="discipline-desc">{{ $discipline->description }}</div>
                                                            </div>
                                                            <div>
                                                                <div class="discipline-desc">{{ $discipline->class_school }} класс</div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Закрыть</button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="container directions-container">
            <h2 class="text-start">Рассписание</h2>

            <div class="schedule-table">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                        <tr class="table-th-schedule">
                            <th style="width: 15%;background-color: #712cf9 !important;
                              color: white !important;">День недели</th>
                            <th style="width: 15%;background-color: #712cf9 !important;
                              color: white !important;">Дисциплина</th>
                            <th style="width: 15%;background-color: #712cf9 !important;
                              color: white !important;">Время</th>
                            <th style="width: 15%;background-color: #712cf9 !important;
                              color: white !important;">Аудитория</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($schedule as $day)
                            @php
                                $weekdayName = [
                                    1 => 'Понедельник',
                                    2 => 'Вторник',
                                    3 => 'Среда',
                                    4 => 'Четверг',
                                    5 => 'Пятница',
                                    6 => 'Суббота',
                                    7 => 'Воскресенье'
                                ][$day['weekday']] ?? 'День '.$day['weekday'];
                            @endphp

                            @if(count($day['items']) > 0)
                                @foreach($day['items'] as $index => $item)
                                    <tr>
                                        @if($index === 0)
                                            <td rowspan="{{ count($day['items']) }}" class="align-middle text-center bg-light">
                                                <strong>{{ $weekdayName }}</strong>
                                            </td>
                                        @endif
                                        <td>{{ $item['discipline_name'] ?? 'Не указано' }}</td>
                                        <td>{{ \Carbon\Carbon::parse($item['time_start'])->format('H:i') }}</td>
                                        <td class="text-center">{{ $item['auditory'] ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td class="text-center bg-light">
                                        <strong>{{ $weekdayName }}</strong>
                                    </td>
                                    <td colspan="3" class="text-muted text-center">Нет занятий</td>
                                </tr>
                            @endif
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <section class="container container-form">
            <h2 class="">Записаться на курс</h2>

            <div id="vue-form-school">
                <formschool
                    :sections="{{ $sections }}"
                ></formschool>
            </div>
        </section>

    </div>
@endsection
