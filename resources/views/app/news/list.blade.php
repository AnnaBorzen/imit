@extends('layouts.app')

@section('content')

<div class="container">

    <div class="news-home">
        <div class="news-home-header">
            <div class="news-home-title">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{route('app.main')}}">Главная</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Новости</li>
                    </ol>
                </nav>
                <h1 class="news-main-title">Новости</h1>
                <p class="news-subtitle">Выберите интересующие вас группы</p>
            </div>

            <div class="news-home-image">
                <img src="{{ asset('img/news.png') }}" alt="Новости" class="news-hero-img">
            </div>
        </div>

        <div class="news-filter-card">
            <div class="card news-filter-container">
                <div class="card-body">
                    <form method="GET" action="{{ route('app.news') }}" class="news-filter-form">
                        <div class="row g-3">
                            <!-- Группы -->
                            <div class="col-md-8">
                                <div class="filter-groups-container">
                                    <h5 class="filter-section-title">Группы новостей</h5>
                                    <div class="filter-groups-grid">
                                        @foreach($groups_vk as $group_vk)
                                            <div class="form-check filter-group-item">
                                                <input class="form-check-input" type="checkbox" name="news_groups[]"
                                                       value="{{ $group_vk->id }}" id="group_{{ $group_vk->id }}">
                                                <label class="form-check-label" for="group_{{ $group_vk->id }}">
                                                    {{ $group_vk->name }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <!-- Сортировка -->
                            <div class="col-md-4">
                                <div class="filter-sort-container">
                                    <h5 class="filter-section-title">Сортировка</h5>
                                    <select class="form-select filter-sort-select">
                                        <option selected>По дате</option>
                                        <option value="popular">По популярности</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Кнопки -->
                            <div class="col-12">
                                <div class="filter-actions">
                                    <button type="submit" class="btn btn-primary btn-bd-primary">
                                        <i class="bi bi-funnel-fill me-2"></i>Применить фильтр
                                    </button>
                                    <a href="{{ url()->current() }}" class="btn btn-outline-secondary filter-reset-btn">
                                        <i class="bi bi-arrow-counterclockwise me-2"></i>Сбросить
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
    @foreach($news as $new)
            <div class="col-md-4 mb-4">
                <div class="news-card">
                    <img src="{{ $new->images_first->url ?? asset('img/no_photo.png') }}" class="news-image" alt="{{ $new->group->name }}">
                    <div class="news-body">
                        <h5 class="news-title"><b>{{ $new->group->name }}</b></h5>
                        <div class="news-date">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-calendar" viewBox="0 0 16 16">
                                <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5M1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4z"/>
                            </svg>
                            {{ \Carbon\Carbon::parse($new->date_publish)->format('d.m.Y H:i') }}
                        </div>
                        <p class="news-text">{{ Str::limit($new->short_text, 150) }}</p>
                        <div class="news-footer">
                            <button class="btn btn-primary open-news-modal btn-bd-primary" data-bs-toggle="modal" data-bs-target="#newsModal{{ $new->id }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd" d="M8.636 3.5a.5.5 0 0 0-.5-.5H1.5A1.5 1.5 0 0 0 0 4.5v10A1.5 1.5 0 0 0 1.5 16h10a1.5 1.5 0 0 0 1.5-1.5V7.864a.5.5 0 0 0-1 0V14.5a.5.5 0 0 1-.5.5h-10a.5.5 0 0 1-.5-.5v-10a.5.5 0 0 1 .5-.5h6.636a.5.5 0 0 0 .5-.5"/>
                                    <path fill-rule="evenodd" d="M16 .5a.5.5 0 0 0-.5-.5h-5a.5.5 0 0 0 0 1h3.793L6.146 9.146a.5.5 0 1 0 .708.708L15 1.707V5.5a.5.5 0 0 0 1 0z"/>
                                </svg>
                                Открыть
                            </button>
                            <div class="news-views">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8M1.173 8a13 13 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5s3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5s-3.879-1.168-5.168-2.457A13 13 0 0 1 1.172 8z"/>
                                    <path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5M4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0"/>
                                </svg>
                                {{ $new->views_count }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Модальное окно новости -->
            <div class="modal fade" id="newsModal{{ $new->id }}" tabindex="-1" aria-labelledby="newsModalLabel{{ $new->id }}" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="newsModalLabel{{ $new->id }}">{{ $new->group->name }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="news-meta">
                    <span class="news-meta-item">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5M1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4z"/>
                        </svg>
                        {{ \Carbon\Carbon::parse($new->date_publish)->format('d.m.Y H:i') }}
                    </span>
                                <span class="news-meta-item">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8M1.173 8a13 13 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5s3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5s-3.879-1.168-5.168-2.457A13 13 0 0 1 1.172 8z"/>
                            <path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5M4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0"/>
                        </svg>
                        {{ $new->views_count }} просмотров
                    </span>
                            </div>

                            <div class="news-modal-image">
                                <img src="{{ $new->images_first->url ?? asset('img/no_photo.png') }}" class="img-fluid" alt="{{ $new->group->name }}">
                            </div>

                            <div class="news-content">
                                {!! $new->text !!}
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
                        </div>
                    </div>
                </div>
            </div>
    @endforeach

        <div class="d-flex justify-content-center mt-4">
            {{ $news->links('pagination::bootstrap-5') }}
        </div>
    </div>

</div>
@endsection
