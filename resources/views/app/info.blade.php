@extends('layouts.app')

@section('content')
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{route('app.main')}}">Главная</a></li>
                <li class="breadcrumb-item active" aria-current="page">О нас</li>
            </ol>
        </nav>
        <h2>О нас</h2>
        <div class="imit-container">
            <section class="imit-intro">
                <h1 class="imit-title">Институт математики и информационных технологий</h1>
                <hr>

                <div class="imit-text-block">
                    <p>Математика - это наука о количественных отношениях и пространственных формах действительного мира. Фундаментальная роль этой науки прежде всего обусловлена универсальным языком, который может быть применен к исследованию окружающего нас мира.</p>

                    <p>При этом область применения математических методов непрерывно расширяется, и сегодня трудно назвать сферу человеческой деятельности, которая не использовала бы в той или иной степени математику и ее приложения. В числе таких сфер особенно стоит отметить информационные технологии и компьютерные науки.</p>
                </div>
            </section>

            <section class="imit-history">
                <h2 class="imit-section-title">История института</h2>
                <div class="imit-timeline">
                    <div class="timeline-item">
                        <div class="timeline-year">1980-1981</div>
                        <div class="timeline-content">Часть факультета естественных и гуманитарных наук</div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-year">1982-1985</div>
                        <div class="timeline-content">Физико-математический факультет</div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-year">1985</div>
                        <div class="timeline-content">Создание математического факультета</div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-year">2007</div>
                        <div class="timeline-content">Переименование в Факультет математики и информационных технологий</div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-year">2012</div>
                        <div class="timeline-content">Преобразование в Институт математики и информационных технологий</div>
                    </div>
                </div>
            </section>

            <section class="imit-stats">
                <h2 class="imit-section-title">Институт сегодня</h2>
                <div class="stats-grid">
                    <div class="stat-item">
                        <div class="stat-number">900</div>
                        <div class="stat-label">студентов</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">70</div>
                        <div class="stat-label">преподавателей</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">12</div>
                        <div class="stat-label">докторов наук</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">40+</div>
                        <div class="stat-label">кандидатов наук</div>
                    </div>
                </div>

                <h3 class="imit-subtitle">Кафедры института:</h3>
                <ul class="imit-departments">
                    <li>Математического анализа и теории функций</li>
                    <li>Фундаментальной информатики и оптимального управления</li>
                    <li>Компьютерных наук и экспериментальной математики</li>
                    <li>Информационных систем и компьютерного моделирования</li>
                </ul>
            </section>

            <section class="imit-advantages">
                <h2 class="imit-section-title">Преимущества обучения</h2>
                <div class="advantages-grid">
                    <div class="advantage-card">
                        <div class="row">
                            <div class="advantage-icon col-2">💻</div>
                            <h4 class="col-8" style="font-size: 18px;font-weight: 800">Современные компьютерные классы</h4>
                        </div>
                        <p>Оборудованные компьютерами под управлением Linux и Windows с лицензионным ПО от Microsoft Dreamspark</p>
                    </div>
                    <div class="advantage-card">
                        <div class="row">
                            <div class="advantage-icon col-2">🔬</div>
                            <h4 class="col-8" style="font-size: 18px;font-weight: 800">Научная деятельность</h4>
                        </div>
                        <p>Преподаватели участвуют в международных конференциях, публикуются в ведущих журналах, получают научные гранты</p>
                    </div>
                    <div class="advantage-card">
                        <div class="row">
                            <div class="advantage-icon col-2">🏆</div>
                            <h4 class="col-9" style="font-size: 18px; font-weight: 800">Спортивное программирование</h4>
                        </div>
                        <p>Сборная университета по программированию регулярно участвует в чемпионатах мира</p>
                    </div>
                    <div class="advantage-card">
                        <div class="row">
                            <div class="advantage-icon col-2">🌐</div>
                            <h4 class="col-8" style="font-size: 18px;font-weight: 800">Международное признание</h4>
                        </div>
                        <p>Университетское математическое образование России признано во всем мире</p>
                    </div>
                </div>
            </section>

            <section class="imit-graduates">
                <h2 class="imit-section-title">Наши выпускники</h2>
                <div class="graduates-content">
                    <p>Выпускники института сочетают фундаментальную математическую подготовку с практическими навыками программирования. Они работают:</p>

                    <div class="companies-grid">
                        <div class="company-logo">ЛУКОЙЛ</div>
                        <div class="company-logo">Волжский трубный завод</div>
                        <div class="company-logo">Волжский алюминиевый завод</div>
                        <div class="company-logo">IT-компании Москвы</div>
                        <div class="company-logo">Банки региона</div>
                        <div class="company-logo">Вузы Волгограда</div>
                    </div>

                    <blockquote class="imit-quote">
                        "Лучших выпускников отличает активность, трудолюбие, самостоятельность и любовь к истине. Они успешно конкурируют на рынке труда и быстро осваивают новые сферы деятельности."
                    </blockquote>
                </div>
            </section>
        </div>
    </div>

@endsection
