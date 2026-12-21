@extends('layouts.app')

@section('content')
    <div class="container student-page">
        <nav aria-label="breadcrumb" class="mt-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('app.main') }}">Главная</a></li>
                <li class="breadcrumb-item active" aria-current="page">Студенту</li>
            </ol>
        </nav>

        <h2 class="student-page-title">
            <i class="bi bi-book" aria-hidden="true"></i>
            Студенту
        </h2>

        <hr>

        {{-- Информационные блоки --}}
        @include('app.section.student.info-blocks')

        {{-- Расписание --}}
        @include('app.section.student.schedule-table', [
            'title' => 'Расписание',
            'schedules' => $generalSchedules->where('type_schedule_id', 4),
            'empty' => 'Расписание пока не опубликовано',
        ])

        {{-- График комиссий --}}
        @include('app.section.student.schedule-table', [
            'title' => 'График комиссий',
            'schedules' => $generalSchedules->where('type_schedule_id', 1),
            'empty' => 'График комиссий пока не опубликован',
        ])

        {{-- График пересдач --}}
        @include('app.section.student.schedule-table', [
            'title' => 'График пересдач',
            'schedules' => $generalSchedules->where('type_schedule_id', 2),
            'empty' => 'График пересдач пока не опубликован',
        ])

        {{-- График сессий --}}
        @include('app.section.student.schedule-table', [
            'title' => 'График сессий',
            'schedules' => $generalSchedules->where('type_schedule_id', 3),
            'empty' => 'График сессий пока не опубликован',
        ])

        {{-- График внутрисеместровых аттестаций --}}
        @include('app.section.student.intra-semester-table')

        {{-- Новости, журнал, основные разделы --}}
        @include('app.section.student.promo')
    </div>
@endsection
