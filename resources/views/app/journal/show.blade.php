@extends('layouts.app')

@section('content')
    <div class="container">
        <nav aria-label="breadcrumb" class="m-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{route('app.main')}}">Главная</a></li>
                <li class="breadcrumb-item"><a href="{{ route('app.journal') }}">Журнал</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $article->title_ru }}</li>
            </ol>
        </nav>
    </div>
    <div class="article-container">
    <div class="article-header">
        <h1 class="article-title">{{ $article->title_ru }}</h1>

        <div class="article-meta">
            <div class="stat-item">
                <span class="stat-icon"><svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="currentColor" class="bi bi-person-circle" viewBox="0 0 16 16">
  <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0"/>
  <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1"/>
</svg></span>
                <span>Автор: {{ $article->author }}</span>
            </div>
            <div class="stat-item">
                <span class="stat-icon"><svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="currentColor" class="bi bi-calendar" viewBox="0 0 16 16">
  <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5M1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4z"/>
</svg></span>
                <span>Опубликовано: {{ $article->created_at->format('d.m.Y') }}</span>
            </div>
            <div class="stat-item">
                <span class="stat-icon"><svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="currentColor" class="bi bi-eye" viewBox="0 0 16 16">
  <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8M1.173 8a13 13 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5s3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5s-3.879-1.168-5.168-2.457A13 13 0 0 1 1.172 8z"/>
  <path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5M4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0"/>
</svg></span>
                <span>Просмотров: {{ $article->views_count }}</span>
            </div>
        </div>

        @if($article->keywords_ru)
            <div class="article-keywords">
                @foreach(explode(' ', $article->keywords_ru) as $keyword)
                    <span class="keyword-badge">{{ $keyword }}</span>
                @endforeach
            </div>
        @endif

        @if($article->keywords_en)
            <div class="article-keywords">
                @foreach(explode(' ', $article->keywords_en) as $keyword)
                    <span class="keyword-badge">{{ $keyword }}</span>
                @endforeach
            </div>
        @endif

        <div class="article-abstract mt-4">
            <h5>Аннотация:</h5>
            <p>{{ $article->annotation_ru }}</p>
            <h5>Аннотация_en:</h5>
            <p>{{ $article->annotation_en }}</p>
        </div>
    </div>

    <div class="pdf-viewer-container">
        <embed
            src="{{ Storage::url($article->path_file) }}"
            type="application/pdf"
            width="100%"
            height="100%">
    </div>

    <div class="article-actions">
        <a href="{{ Storage::url($article->path_file) }}" download class="btn btn-download">
            Скачать PDF
        </a>
    </div>
</div>

@endsection
