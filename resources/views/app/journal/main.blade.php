@extends('layouts.app')

@section('content')
    <div class="container">
        <nav aria-label="breadcrumb" class="m-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{route('app.main')}}">Главная</a></li>
                <li class="breadcrumb-item active" aria-current="page">Журнал</li>
            </ol>
        </nav>

        <div class="row journal-home">
            <div class="col-7">
                <h2 class="journal-h2">Научный журнал</h2>
                <form action="{{ route('app.journal') }}" method="GET" class="mb-4">
                    <div class="input-group input-group-mobile">
                        <input type="text" name="search" class="form-control" placeholder="Поиск по названию статей..." value="{{ request('search') }}">
                        <button class="btn btn-primary btn-bd-primary" type="submit">
                            <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
                                <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0"/>
                            </svg>
                        </button>
                    </div>
                </form>
                <p>Слияние идей: физика, математика и IT — ключи к будущим открытиям!</p>
                <div>
                    <a href="{{ route('login.journal') }}" type="button" class="btn btn-primary btn-bd-primary">Стать автором</a>
                </div>
            </div>
            <div class="col-5">
                <img src="{{ asset('img/journal-app.png') }}">
            </div>
        </div>

        <div class="journal-home-mobile">
            <div class="" style="text-align: center">
                <h2 class="journal-h2">Научный журнал</h2>
                <form action="{{ route('app.journal') }}" method="GET" class="m-3">
                    <div class="input-group input-group-mobile row">
                        <input type="text" name="search" class="form-control" placeholder="Поиск по названию статей..." value="{{ request('search') }}">
                        <button class="btn btn-primary  search-btn" type="submit">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-search search-icon" viewBox="0 0 16 16">
                                <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0"/>
                            </svg>
                        </button>
                    </div>
                </form>
                <div class="">
                    <img src="{{ asset('img/journal-app.png') }}" style="width: 200px">
                </div>
                <p>Слияние идей: физика, математика и IT — ключи к будущим открытиям!</p>
                <div>
                    <a href="{{ route('login.journal') }}" type="button" class="btn btn-primary btn-bd-primary">Стать автором</a>
                </div>
                <hr>
            </div>
        </div>

        <div>
            <h2>Популярные статьи</h2>

            @foreach($articles as $article)
                <div class="article-card">
                    <div class="article-title">{{$article->title_ru}}</div>
                    <div class="article-author">Автор: {{$article->author}}</div>

                    <div class="article-annotation">{{$article->annotation_ru}}</div>

                    <div class="article-keywords">
                        @foreach(explode(' ', $article->keywords_ru) as $keyword)
                            <span class="keyword-badge">{{ $keyword }}</span>
                        @endforeach
                    </div>

                    <div class="article-footer">
                        <span class="views-count">
                            <svg class="m-1" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye" viewBox="0 0 16 16">
  <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8M1.173 8a13 13 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5s3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5s-3.879-1.168-5.168-2.457A13 13 0 0 1 1.172 8z"/>
  <path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5M4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0"/>
</svg>
                            {{$article->views_count}} просмотров</span>
                        <span class="created-at">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-calendar" viewBox="0 0 16 16">
  <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5M1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4z"/>
</svg>
                            {{$article->created_at}}
                        </span>
                        <div>
                            <a href="{{ route('app.journal.article', $article->id) }}" type="button" class="btn btn-primary btn-bd-primary">подробнее</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    </div>

@endsection
