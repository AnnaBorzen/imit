@extends('layouts.admin')

@section('content')
    <div id="vue-dnk-sections">
        <dnksections
            :is-edit="true"
            :section="{{ $section }}"
        ></dnksections>
    </div>
@endsection
