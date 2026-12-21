@extends('layouts.admin')

@section('content')
    <div id="vue-dnk-sections">
        <dnksections
            :is-edit="false"
        ></dnksections>
    </div>
@endsection
