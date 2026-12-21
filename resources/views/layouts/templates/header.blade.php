<nav class="navbar navbar-expand-lg navbar-new">
    <div class="container-fluid navbar-new">
        <a class="navbar-brand" href="{{route('app.main')}}">
            <img src="{{asset('/img/logo-w.png')}}" alt="Logo">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-list" viewBox="0 0 16 16" style="color: white">
                <path fill-rule="evenodd" d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5"/>
            </svg>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto"> <!-- Изменили justify-content-end на ms-auto -->
                <li class="nav-item">
                    <a class="nav-link nav-link-new" href="{{route('app.students')}}">расписание</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-link-new" href="{{route('app.contact')}}">контакты</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-link-new" href="{{route('app.info')}}">о нас</a>
                </li>
                <li class="nav-item d-flex justify-content-center"> <!-- Добавили обертку для кнопки -->
                    <a href="{{ route('app.journal') }}" class="btn btn-primary btn-bd-primary-new">журнал</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<div class="navbar-divider"></div> <!-- Добавили класс для разделительной линии -->
