@extends('layouts.app')

@section('content')
    <div class="container">
        <a href="{{route('app.schedule.export', $id)}}">Скачать</a>
        <table class="table table-bordered">
            <thead>
            <tr>
                <th>День недели</th>
                <th>Время</th>
                @foreach($allGroups as $group)
                    <th>{{ $group }}</th>
                @endforeach
            </tr>
            </thead>
            <tbody>
            @php
                $lastDay = null;
                $dayCount = [];
                $subjectMergeData = [];
                foreach($scheduleData as $dayTimeKey => $groups) {
                    list($day, $time) = explode(' ', $dayTimeKey, 2);
                    if (!isset($dayCount[$day])) {
                        $dayCount[$day] = 0;
                    }
                    $dayCount[$day]++;
                    foreach($groups as $group => $subjects) {
                        foreach($subjects as $subject) {
                            $subjectKey = $subject['auditory'] . $day . $time;
                            if (!isset($subjectMergeData[$subjectKey])) {
                                $subjectMergeData[$subjectKey] = 1;
                            } else {
                                $subjectMergeData[$subjectKey]++;
                            }
                        }
                    }
                }
            @endphp


            @foreach($scheduleData as $dayTimeKey => $groups)
                @php
                    list($day, $time) = explode(' ', $dayTimeKey, 2);
                    $isNewDay = $day !== $lastDay;
                    if ($isNewDay) {
                        $lastDay = $day;
                        $printedSubjects = [];
                    }
                @endphp
                <tr>
                    @if($isNewDay)
                        <td rowspan="{{ $dayCount[$day] }}">{{ $day }}</td>
                    @endif
                    <td>{{ $time }}</td>
                    @foreach($allGroups as $group)
                        @php
                            $subjects = $groups[$group] ?? [];
                            $subject = count($subjects) > 0 ? $subjects[0] : null;
                            $subjectKey = $subject ? $subject['auditory'] . $day . $time : '';
                        @endphp
                        @if($subject && $subjectMergeData[$subjectKey] > 1 && !isset($printedSubjects[$subjectKey]))
                            <td style="text-align: center;" colspan="{{ $subjectMergeData[$subjectKey] }}">
                                {{ $subject['subject'] }} ({{ $subject['type_of_discipline'] }}),
                                {{ $subject['teacher_post'] }} {{ $subject['teacher_surname'] }}
                                {{ $subject['teacher_name'] }} {{ $subject['teacher_patronymic'] }},
                                {{ $subject['auditory'] }}
                            </td>
                            @php
                                $printedSubjects[$subjectKey] = true;
                            @endphp
                        @elseif($subject && !isset($printedSubjects[$subjectKey]))
                            <td style="text-align: center;">
                                {{ $subject['subject'] }} ({{ $subject['type_of_discipline'] }}),
                                {{ $subject['teacher_post'] }} {{ $subject['teacher_surname'] }}
                                {{ $subject['teacher_name'] }} {{ $subject['teacher_patronymic'] }},
                                {{ $subject['auditory'] }}
                            </td>
                        @else
                            <td></td>
                        @endif
                    @endforeach
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
