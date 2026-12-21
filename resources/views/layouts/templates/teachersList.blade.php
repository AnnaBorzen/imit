<div class="department-info department-info-teachers">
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

<div class="department-info department-info-teachers-mobile">
    <div class="department-head"><b>Преподавательский состав</b></div>
    <ul class="contact-list" style="text-align: center; width: 100%">
        <li class="department-info-item">
            <div style="text-align: center; width: 100%">
                <table class="table" style="text-align: center; width: 100%">
                    <thead>
                    <tr>
                        <th scope="col">ФИО</th>
                        <th scope="col">Контактные данные</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($teachers as $teacher)
                        <tr>
                            <td>
                                <img class="img-teacher" src="{{$teacher->img_path ? Storage::url($teacher->img_path) : asset('/img/no-photo-teacher.png')}}" alt="">
                                <br>
                                {{$teacher->surname . ' ' . $teacher->name . ' ' .$teacher->patronymic}}
                                <br>
                                <b>{{ $teacher->post }}</b>
                            </td>
                            <td>
                                {{ $teacher->email }} <br>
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
