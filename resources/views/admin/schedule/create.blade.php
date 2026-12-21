@extends('layouts.admin')

@section('content')
    <div id="vue-schedule">
        <schedule
            :is-edit="false"
        ></schedule>
    </div>
@endsection
