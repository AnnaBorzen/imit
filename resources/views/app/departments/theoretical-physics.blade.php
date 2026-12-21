@extends('layouts.app')

@section('content')
    <div class="container">
        <nav aria-label="breadcrumb" style="margin-top: 30px">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{route('app.main')}}">Главная</a></li>
                <li class="breadcrumb-item active" aria-current="page">Кафедра теоретической физики и волновых процессов</li>
            </ol>
        </nav>
        <h2>Кафедра теоретической физики и волновых процессов</h2>

        <div class="department-info">
            <img src="{{ asset('img/departaments/mihailova.jpg') }}" style="width: 200px; border-radius: 20px">
            <div class="department-head">
                <span>
                    <b>Заведующий кафедрой:</b> Михайлова Валентина Александровна д.ф.-м.н., доцент
                </span>
            </div>
            <ul class="contact-list">
                <li class="department-info-item">
                    <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M12.166 8.94c-.524 1.062-1.234 2.12-1.96 3.07A32 32 0 0 1 8 14.58a32 32 0 0 1-2.206-2.57c-.726-.95-1.436-2.008-1.96-3.07C3.304 7.867 3 6.862 3 6a5 5 0 0 1 10 0c0 .862-.305 1.867-.834 2.94M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10"/>
                        <path d="M8 8a2 2 0 1 1 0-4 2 2 0 0 1 0 4m0 1a3 3 0 1 0 0-6 3 3 0 0 0 0 6"/>
                    </svg>
                    400062, Южный федеральный округ, Волгоградская область, г. Волгоград, ул. Богданова, 32, корпус К, каб. 2-16
                </li>
                <li class="phone">
                    <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.6 17.6 0 0 0 4.168 6.608 17.6 17.6 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.68.68 0 0 0-.58-.122l-2.19.547a1.75 1.75 0 0 1-1.657-.459L5.482 8.062a1.75 1.75 0 0 1-.46-1.657l.548-2.19a.68.68 0 0 0-.122-.58zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.68.68 0 0 0 .178.643l2.457 2.457a.68.68 0 0 0 .644.178l2.189-.547a1.75 1.75 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.6 18.6 0 0 1-7.01-4.42 18.6 18.6 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877z"/>
                    </svg>
                    8(442)46-08-12
                </li>
                <li class="email">
                    <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1zm13 2.383-4.708 2.825L15 11.105zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741M1 11.105l4.708-2.897L1 5.383z"/>
                    </svg>
                    tf@volsu.ru
                </li>
            </ul>
        </div>

        <div class="department-info">
            <div class="department-head">ОБРАЗОВАТЕЛЬНЫЕ ПРОГРАММЫ КАФЕДРЫ</div>
            <ul class="contact-list">
                <li class="department-info-item d-flex flex-column">
                    <div class="department-info-item-h">
                        Направление подготовки бакалавров (срок обучения 4 года):
                    </div>
                    <div>
                        <ul>
                            <li>
                                <b>03.03.01 </b> - «Прикладные математика и физика»
                                (профиль: Компьютерное моделирование физических процессов);
                            </li>
                            <li>
                                <b>03.03.02 </b> - «Физика»
                                (профиль: Компьютерное моделирование физических процессов);
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="department-info-item d-flex flex-column">
                    <div class="department-info-item-h">
                        Направление подготовки магистров (срок обучения 2 года):
                    </div>
                    <div>
                        <ul>
                            <li>
                                <b>03.04.02 </b> - «Физика» (профиль: Компьютерная физика);
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="department-info-item d-flex flex-column">
                    <div class="department-info-item-h">
                        Направление подготовки аспирантов (срок обучения 4 года) 03.06.01 «Физика и астрономия»
                    </div>
                    <div>
                        <ul>
                            <li>
                                <b>01.03.02 </b> - «Астрофизика и звездная астрономия»;
                            </li>
                            <li>
                                <b>01.04.17 </b> - «Химическая физика, горение и взрыв, физика экстремальных состояний вещества»
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>
        </div>

        <div class="department-info department-info-teachers">
            <div class="department-head"><b>Преподавательский состав</b></div>
            <ul class="contact-list" style="text-align: center; width: 100%">
                <li class="department-info-item">
                    <div style="text-align: center; width: 100%">
                        <table class="table" style="text-align: center; width: 100%">
                            <thead>
                            <tr>
                                <th scope="col">Фото</th>
                                <th scope="col">ФИО</th>
                                <th scope="col">Должность</th>
                                <th scope="col">Контактные данные</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($teachers as $teacher)
                                <tr>
                                    <td>
                                        <img class="img-teacher" src="{{$teacher->img_path ? Storage::url($teacher->img_path) : asset('/img/no-photo-teacher.png')}}" alt="">
                                    </td>
                                    <td>{{$teacher->surname . ' ' . $teacher->name . ' ' .$teacher->patronymic}}</td>
                                    <td>{{ $teacher->post }}</td>
                                    <td>
                                        {{ $teacher->email }}
                                        {{ $teacher->phone }}
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-center mt-4">
                            {{ $teachers->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                </li>
            </ul>
        </div>

        @include('layouts.templates.teachersList')
    </div>
@endsection
