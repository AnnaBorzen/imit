@extends('layouts.admin')

@section('content')
    <div id="vue-dnk-schedule">
        <dnkschedule
            :initial-schedule="{{  json_encode($schedule) }}"
        ></dnkschedule>
    </div>
@endsection
