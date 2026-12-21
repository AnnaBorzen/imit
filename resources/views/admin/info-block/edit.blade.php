@extends('layouts.admin')

@section('content')
    <div id="vue-info-block-form">
        <infoblockform
            :info-block="{{  json_encode($infoBlock) }}"
        ></infoblockform>
    </div>
@endsection
