@extends('layouts.admin')

@section('content')
    <div id="vue-intra-semester-form">
        <intrasemesterform
            :intra-semesters="{{  json_encode($intraSemesters) }}"
        ></intrasemesterform>
    </div>
@endsection
