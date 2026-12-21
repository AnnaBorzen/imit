@extends('layouts.admin')

@section('content')
    <div id="vue-schedule">
        <schedule
            :schedule-general="{{ $generalSchedule }}"
            :is-edit="true",
        ></schedule>
    </div>
@endsection
