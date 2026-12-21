{{-- Нижний промо-блок страницы: новости, журнал, основные разделы --}}
<section class="student-promo">
    <div class="student-promo-card">
        <p class="student-promo-text">
            Узнайте последние <span class="text-accent">новости</span> и <span class="text-accent">события</span> ИМИТ
        </p>
        <img src="{{ asset('img/news_students.png') }}" alt="Новости ИМИТ" class="student-promo-image">
        <a class="btn btn-bd-primary student-promo-btn" href="{{ route('app.news') }}">
            <i class="bi bi-newspaper" aria-hidden="true"></i>
            Перейти
        </a>
    </div>

    <div class="student-promo-card student-promo-card--wide">
        <img src="{{ asset('img/journal_students.png') }}" alt="Журнал ИМИТ" class="student-promo-image">
        <div class="student-promo-card-body">
            <p class="student-promo-text">
                Полезная информация и научные статьи в разделе <span class="text-accent">журнал</span>
            </p>
            <a class="btn btn-bd-primary student-promo-btn" href="{{ route('app.journal') }}">
                <i class="bi bi-journal-text" aria-hidden="true"></i>
                Перейти
            </a>
        </div>
    </div>

    <div class="student-promo-card student-promo-links">
        <h3 class="student-promo-title">
            <i class="bi bi-list-ul" aria-hidden="true"></i>
            Основные разделы
        </h3>
        <div class="list-group student-promo-list">
            <a href="{{ route('app.teachers') }}" class="list-group-item list-group-item-action">Преподаватели</a>
            <a href="{{ route('app.students') }}" class="list-group-item list-group-item-action">Расписание</a>
            <a href="{{ route('app.news') }}" class="list-group-item list-group-item-action">Новости</a>
            <a href="{{ route('app.info') }}" class="list-group-item list-group-item-action">О нас</a>
            <a href="{{ route('app.journal') }}" class="list-group-item list-group-item-action">Журнал</a>
        </div>
    </div>
</section>
