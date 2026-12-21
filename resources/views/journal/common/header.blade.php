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
                    @if(auth()->user()->role === 'redactor')
                        <a class="nav-link" href="{{ route('journal.articles.index') }}">все статьи</a>
                    @else
                        <a class="nav-link disabled" href="#" aria-disabled="true" tabindex="-1">все статьи</a>
                    @endif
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
