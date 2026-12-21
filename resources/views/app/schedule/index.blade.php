@extends('layouts.app')

@section('content')
    <div class="container">
        <ul>
            @foreach($schedules as $schedule)
                <li><a href="{{route('app.schedule.show', $schedule->id)}}">
                        {{$schedule->name}}
                        @foreach ($schedule->groups as $index => $group)
                            {{ $group }} - {{ $schedule->courses[$index] }} курс
                    @endforeach
                </li> </a>
            @endforeach
        </ul>
    </div>
@endsection
