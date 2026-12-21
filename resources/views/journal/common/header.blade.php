<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('app.journal') }}" style="margin-left: 150px"> <b>ЖУРНАЛ</b><img src="{{asset('/img/logo.png')}}" alt=""></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <img src="{{asset('/img/logo.png')}}" alt="">
        </button>
        <div class="collapse navbar-collapse d-flex justify-content-end" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="{{ route('journal.list') }}">мои статьи</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ auth()->user()->role === 'admin' || auth()->user()->role === 'redactor' ? '' : 'disabled' }}"
                       href="{{ auth()->user()->role === 'admin' || auth()->user()->role === 'redactor' ? route('journal.articles.index') : '#' }}"
                       @if(auth()->user()->role  === 'admin' || auth()->user()->role === 'redactor') aria-disabled="true" @endif
                       >все статьи</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="{{ route('journal.author.update') }}">мой профиль</a>
                </li>
                <li>
                    <a href="{{ route('journal.store') }}" type="button" class="btn btn-primary btn-bd-primary">создать статью</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<hr>
