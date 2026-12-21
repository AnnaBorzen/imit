@extends('layouts.app')

@section('content')
    <div style="background-color: #3f28d5; padding-bottom: 50px; padding-top: 50px;">

    <div class="container main-desktop-only">
        <div class="btn-container-main position-relative">
            <a href="{{ route('app.applicant') }}" class="btn btn-primary btn-main-bd">АБИТУРИЕНТУ</a>
            <a href="{{ route('app.students') }}" class="btn btn-primary btn-main-bd">СТУДЕНТУ</a>
            <a href="{{ route('app.schoolStudent') }}" class="btn btn-primary btn-main-bd">ШКОЛЬНИКУ</a>

            <svg xmlns="http://www.w3.org/2000/svg" width="35" height="35" fill="currentColor" class="bi bi-stars" viewBox="0 0 16 16" style="color: white">
                <path d="M7.657 6.247c.11-.33.576-.33.686 0l.645 1.937a2.89 2.89 0 0 0 1.829 1.828l1.936.645c.33.11.33.576 0 .686l-1.937.645a2.89 2.89 0 0 0-1.828 1.829l-.645 1.936a.361.361 0 0 1-.686 0l-.645-1.937a2.89 2.89 0 0 0-1.828-1.828l-1.937-.645a.361.361 0 0 1 0-.686l1.937-.645a2.89 2.89 0 0 0 1.828-1.828zM3.794 1.148a.217.217 0 0 1 .412 0l.387 1.162c.173.518.579.924 1.097 1.097l1.162.387a.217.217 0 0 1 0 .412l-1.162.387A1.73 1.73 0 0 0 4.593 5.69l-.387 1.162a.217.217 0 0 1-.412 0L3.407 5.69A1.73 1.73 0 0 0 2.31 4.593l-1.162-.387a.217.217 0 0 1 0-.412l1.162-.387A1.73 1.73 0 0 0 3.407 2.31zM10.863.099a.145.145 0 0 1 .274 0l.258.774c.115.346.386.617.732.732l.774.258a.145.145 0 0 1 0 .274l-.774.258a1.16 1.16 0 0 0-.732.732l-.258.774a.145.145 0 0 1-.274 0l-.258-.774a1.16 1.16 0 0 0-.732-.732L9.1 2.137a.145.145 0 0 1 0-.274l.774-.258c.346-.115.617-.386.732-.732z"/>
            </svg>
        </div>
        <div class="text-homepage" style="color: white">
            <svg xmlns="http://www.w3.org/2000/svg" width="35" height="35" fill="currentColor" class="bi bi-stars" viewBox="0 0 16 16">
                <path d="M7.657 6.247c.11-.33.576-.33.686 0l.645 1.937a2.89 2.89 0 0 0 1.829 1.828l1.936.645c.33.11.33.576 0 .686l-1.937.645a2.89 2.89 0 0 0-1.828 1.829l-.645 1.936a.361.361 0 0 1-.686 0l-.645-1.937a2.89 2.89 0 0 0-1.828-1.828l-1.937-.645a.361.361 0 0 1 0-.686l1.937-.645a2.89 2.89 0 0 0 1.828-1.828zM3.794 1.148a.217.217 0 0 1 .412 0l.387 1.162c.173.518.579.924 1.097 1.097l1.162.387a.217.217 0 0 1 0 .412l-1.162.387A1.73 1.73 0 0 0 4.593 5.69l-.387 1.162a.217.217 0 0 1-.412 0L3.407 5.69A1.73 1.73 0 0 0 2.31 4.593l-1.162-.387a.217.217 0 0 1 0-.412l1.162-.387A1.73 1.73 0 0 0 3.407 2.31zM10.863.099a.145.145 0 0 1 .274 0l.258.774c.115.346.386.617.732.732l.774.258a.145.145 0 0 1 0 .274l-.774.258a1.16 1.16 0 0 0-.732.732l-.258.774a.145.145 0 0 1-.274 0l-.258-.774a1.16 1.16 0 0 0-.732-.732L9.1 2.137a.145.145 0 0 1 0-.274l.774-.258c.346-.115.617-.386.732-.732z"/>
            </svg>
            ИНСТИТУТ <span style="color: white">МАТЕМАТИКИ</span>
        </div>
        <div class="text-homepage homepage-text-img" style="color: white">
            <div class="mr30-main">
                <img src="{{ asset('img/back-new-v2.png') }}" alt="" style="width: 100%; height: 100px">
            </div>
            И <span style="color: white; margin-left: 30px"> ИНФОРМАЦИОННЫХ</span>
        </div>
        <div class="text-homepage homepage-text-img" style="color: white">
            ТЕХНОЛОГИЙ
            <svg style="margin-left: 80px" xmlns="http://www.w3.org/2000/svg" width="68" height="68" fill="currentColor" class="bi bi-pc-display-horizontal" viewBox="0 0 16 16">
                <path d="M1.5 0A1.5 1.5 0 0 0 0 1.5v7A1.5 1.5 0 0 0 1.5 10H6v1H1a1 1 0 0 0-1 1v3a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-3a1 1 0 0 0-1-1h-5v-1h4.5A1.5 1.5 0 0 0 16 8.5v-7A1.5 1.5 0 0 0 14.5 0zm0 1h13a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-.5.5h-13a.5.5 0 0 1-.5-.5v-7a.5.5 0 0 1 .5-.5M12 12.5a.5.5 0 1 1 1 0 .5.5 0 0 1-1 0m2 0a.5.5 0 1 1 1 0 .5.5 0 0 1-1 0M1.5 12h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1 0-1M1 14.25a.25.25 0 0 1 .25-.25h5.5a.25.25 0 1 1 0 .5h-5.5a.25.25 0 0 1-.25-.25"/>
            </svg>
        </div>
        <div class="homepage-text-div" style="width: 100%;color: #e3e3e3; margin-top: 20px">
            <div class="homepage-text-p">
                Откройте мир чисел и алгоритмов - стань экспертом в IT!
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-stars" viewBox="0 0 16 16">
                    <path d="M7.657 6.247c.11-.33.576-.33.686 0l.645 1.937a2.89 2.89 0 0 0 1.829 1.828l1.936.645c.33.11.33.576 0 .686l-1.937.645a2.89 2.89 0 0 0-1.828 1.829l-.645 1.936a.361.361 0 0 1-.686 0l-.645-1.937a2.89 2.89 0 0 0-1.828-1.828l-1.937-.645a.361.361 0 0 1 0-.686l1.937-.645a2.89 2.89 0 0 0 1.828-1.828zM3.794 1.148a.217.217 0 0 1 .412 0l.387 1.162c.173.518.579.924 1.097 1.097l1.162.387a.217.217 0 0 1 0 .412l-1.162.387A1.73 1.73 0 0 0 4.593 5.69l-.387 1.162a.217.217 0 0 1-.412 0L3.407 5.69A1.73 1.73 0 0 0 2.31 4.593l-1.162-.387a.217.217 0 0 1 0-.412l1.162-.387A1.73 1.73 0 0 0 3.407 2.31zM10.863.099a.145.145 0 0 1 .274 0l.258.774c.115.346.386.617.732.732l.774.258a.145.145 0 0 1 0 .274l-.774.258a1.16 1.16 0 0 0-.732.732l-.258.774a.145.145 0 0 1-.274 0l-.258-.774a1.16 1.16 0 0 0-.732-.732L9.1 2.137a.145.145 0 0 1 0-.274l.774-.258c.346-.115.617-.386.732-.732z"/>
                </svg>
            </div>
            <div style="display: flex; justify-content: end;">
                <img src="{{ asset('img/back-new2-v2.png') }}" alt="" style="width: 100%; height: 120px">
            </div>
        </div>
    </div>

        <div class="container main-mobile-only" style="text-align: center">
            <div class="text-homepage" style="color: white">
                ИНСТИТУТ МАТЕМАТИКИ И
                ИНФОРМАЦИОННЫХ
                ТЕХНОЛОГИЙ
            </div>
            <div>
                <img src="{{ asset('img/back-new2-v2.png') }}" alt="" style="width: 100%; height: 90px">
            </div>
            <div class="btn-container-main position-relative">
                <a href="{{ route('app.applicant') }}" class="btn btn-primary btn-main-bd">АБИТУРИЕНТУ</a>
                <a href="{{ route('app.students') }}" class="btn btn-primary btn-main-bd">СТУДЕНТУ</a>
                <a href="{{ route('app.schoolStudent') }}" class="btn btn-primary btn-main-bd">ШКОЛЬНИКУ</a>
            </div>
            <div class="homepage-text-div" style="width: 100%;color: #e3e3e3; margin-top: 10px">
                <div class="homepage-text-p" style="font-size: 18px">
                    Откройте мир чисел и алгоритмов - стань экспертом в IT!
                </div>
            </div>
        </div>
    </div>


    <div class="container">

    <div class="container" style="margin-top: 50px">
        <h2>
            <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="currentColor" class="bi bi-star-fill" viewBox="0 0 16 16">
                <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"/>
            </svg>
            Новости
        </h2>
        <div class="row main-news">
            @foreach($news as $new)
                @if($new->text != null)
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
                                    <button class="btn btn-primary btn-bd-primary open-news-modal" data-bs-toggle="modal" data-bs-target="#newsModal{{ $new->id }}">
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
                @endif
            @endforeach
            <div class="mobile-btn-all-news">
                <a href="{{ route('app.news') }}" class="btn btn-primary btn-main-bd main-news-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-arrow-up-right-circle-fill" viewBox="0 0 16 16">
                        <path d="M0 8a8 8 0 1 0 16 0A8 8 0 0 0 0 8m5.904 2.803a.5.5 0 1 1-.707-.707L9.293 6H6.525a.5.5 0 1 1 0-1H10.5a.5.5 0 0 1 .5.5v3.975a.5.5 0 0 1-1 0V6.707z"/>
                    </svg>
                    все новости
                </a>
            </div>
        </div>
    </div>

    <div class="container"  style="margin-top: 50px; margin-bottom: 50px">
        <h2>
            <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="currentColor" class="bi bi-info-square-fill" viewBox="0 0 16 16">
                <path d="M0 2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm8.93 4.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533zM8 5.5a1 1 0 1 0 0-2 1 1 0 0 0 0 2"/>
            </svg>
            Структура института
        </h2>

        <div class="structure-university-div">
            <div class="structure-university">
                <div class="">
                    <h3>Кафедры</h3>
                    <div>
                        <div class="cards-structure">
                            <div>
                                <a href="{{ route('departments.fundamental-computer-science') }}" class="card-structure">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="currentColor" class="bi bi-arrow-up-right-circle-fill" viewBox="0 0 16 16">
                                        <path d="M0 8a8 8 0 1 0 16 0A8 8 0 0 0 0 8m5.904 2.803a.5.5 0 1 1-.707-.707L9.293 6H6.525a.5.5 0 1 1 0-1H10.5a.5.5 0 0 1 .5.5v3.975a.5.5 0 0 1-1 0V6.707z"/>
                                    </svg>
                                    <div class="card-text">Фундаментальной информатики и оптимального управления</div>
                                </a>
                            </div>
                            <div>
                                <a href="{{ route('departments.information-systems') }}" class="card-structure">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="currentColor" class="bi bi-arrow-up-right-circle-fill" viewBox="0 0 16 16">
                                        <path d="M0 8a8 8 0 1 0 16 0A8 8 0 0 0 0 8m5.904 2.803a.5.5 0 1 1-.707-.707L9.293 6H6.525a.5.5 0 1 1 0-1H10.5a.5.5 0 0 1 .5.5v3.975a.5.5 0 0 1-1 0V6.707z"/>
                                    </svg>
                                    <div class="card-text">Информационных систем и компьютерного моделирования</div>
                                </a>
                            </div>
                            <div>
                                <a href="{{ route('departments.mathematical-analysis') }}" class="card-structure">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="currentColor" class="bi bi-arrow-up-right-circle-fill" viewBox="0 0 16 16">
                                        <path d="M0 8a8 8 0 1 0 16 0A8 8 0 0 0 0 8m5.904 2.803a.5.5 0 1 1-.707-.707L9.293 6H6.525a.5.5 0 1 1 0-1H10.5a.5.5 0 0 1 .5.5v3.975a.5.5 0 0 1-1 0V6.707z"/>
                                    </svg>
                                    <div class="card-text">Математического анализа и теории функций</div>
                                </a>
                            </div>
                        </div>
                        <div class="cards-structure">
                            <div>
                                <a href="{{ route('departments.computer-science') }}" class="card-structure">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="currentColor" class="bi bi-arrow-up-right-circle-fill" viewBox="0 0 16 16">
                                        <path d="M0 8a8 8 0 1 0 16 0A8 8 0 0 0 0 8m5.904 2.803a.5.5 0 1 1-.707-.707L9.293 6H6.525a.5.5 0 1 1 0-1H10.5a.5.5 0 0 1 .5.5v3.975a.5.5 0 0 1-1 0V6.707z"/>
                                    </svg>
                                    <div class="card-text">Компьютерных наук и экспериментальной математики</div>
                                </a>
                            </div>
                            <div>
                                <a href="{{ route('departments.radiophysicists') }}" class="card-structure">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="currentColor" class="bi bi-arrow-up-right-circle-fill" viewBox="0 0 16 16">
                                        <path d="M0 8a8 8 0 1 0 16 0A8 8 0 0 0 0 8m5.904 2.803a.5.5 0 1 1-.707-.707L9.293 6H6.525a.5.5 0 1 1 0-1H10.5a.5.5 0 0 1 .5.5v3.975a.5.5 0 0 1-1 0V6.707z"/>
                                    </svg>
                                    <div class="card-text">Радиофизики</div>
                                </a>
                            </div>
                            <div>
                                <a href="{{ route('departments.theoretical-physics') }}" class="card-structure">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="currentColor" class="bi bi-arrow-up-right-circle-fill" viewBox="0 0 16 16">
                                        <path d="M0 8a8 8 0 1 0 16 0A8 8 0 0 0 0 8m5.904 2.803a.5.5 0 1 1-.707-.707L9.293 6H6.525a.5.5 0 1 1 0-1H10.5a.5.5 0 0 1 .5.5v3.975a.5.5 0 0 1-1 0V6.707z"/>
                                    </svg>
                                    <div class="card-text">Теоретической физики и волновых процессов</div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="">
                    <h3>Научно-образовательные центры</h3>
                    <div class="cards-structure">
                        <div>
                            <a href="{{route('app.noc-physiscs')}}" class="card-structure">
                                <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="currentColor" class="bi bi-arrow-up-right-circle-fill" viewBox="0 0 16 16">
                                    <path d="M0 8a8 8 0 1 0 16 0A8 8 0 0 0 0 8m5.904 2.803a.5.5 0 1 1-.707-.707L9.293 6H6.525a.5.5 0 1 1 0-1H10.5a.5.5 0 0 1 .5.5v3.975a.5.5 0 0 1-1 0V6.707z"/>
                                </svg>
                                <div class="card-text">НОЦ «Химическая физика»</div>
                            </a>
                        </div>
                        <div>
                            <a href="{{route('app.noc-astrophysics')}}" class="card-structure">
                                <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="currentColor" class="bi bi-arrow-up-right-circle-fill" viewBox="0 0 16 16">
                                    <path d="M0 8a8 8 0 1 0 16 0A8 8 0 0 0 0 8m5.904 2.803a.5.5 0 1 1-.707-.707L9.293 6H6.525a.5.5 0 1 1 0-1H10.5a.5.5 0 0 1 .5.5v3.975a.5.5 0 0 1-1 0V6.707z"/>
                                </svg>
                                <div class="card-text">НОЦ «Астрофизика»</div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="homepage-list">
                <h3>Основные разделы</h3>
                <div class="list-group">
                    <a href="{{ route('app.teachers') }}" class="list-group-item list-group-item-action">Преподаватели</a>
                    <a href="{{route('app.students')}}" class="list-group-item list-group-item-action">Расписание</a>
                    <a href="{{ route('app.news') }}" class="list-group-item list-group-item-action">Новости</a>
                    <a href="{{route('app.info')}}" class="list-group-item list-group-item-action">О нас</a>
                    <a href="{{ route('app.journal') }}" class="list-group-item list-group-item-action">Журнал</a>
                </div>
            </div>
        </div>

    </div>
@endsection
