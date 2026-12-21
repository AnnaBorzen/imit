@extends('layouts.app')

@section('content')
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{route('app.main')}}">Главная</a></li>
                <li class="breadcrumb-item active" aria-current="page">Научно-образовательный центр «Химическая физика»</li>
            </ol>
        </nav>
        <h2>Научно-образовательный центр «Химическая физика»</h2>
        <div class="foundation-info">
            <p>Основан приказом ректора ВолГУ О.В. Иншакова № 01-23-261 от 29.04.2009 г.</p>
        </div>
    </div>

    <div class="university-center-page">
            <section class="about-section">
                <h2>О центре</h2>
                <p>НОЦ «Химическая физика» является организационной формой интеграции и координации учебной, научной и инновационной деятельности подразделений ВолГУ, включая международную деятельность и популяризацию научных знаний в области астрофизики.</p>
            </section>

            <div class="grid-container">
                <section class="goals-section">
                    <h2>Основные цели</h2>
                    <ul class="styled-list">
                        <li>Повышение эффективности и качества научно-исследовательских работ</li>
                        <li>Подготовка научных и научно-педагогических кадров в области химической физики</li>
                        <li>Привлечение молодежи в сферы науки, образования и инноваций</li>
                    </ul>
                </section>

                <section class="team-section">
                    <h2>Научный коллектив</h2>
                    <div class="team-stats">
                        <div class="stat-item m-2">
                            <span class="stat-number">4</span>
                            <span class="stat-label">доктора наук</span>
                        </div>
                        <div class="stat-item m-2">
                            <span class="stat-number">4</span>
                            <span class="stat-label">кандидата наук</span>
                        </div>
                        <div class="stat-item m-2">
                            <span class="stat-number">2-5</span>
                            <span class="stat-label">студентов в группе</span>
                        </div>
                    </div>
                </section>
            </div>

            <section class="research-section">
                <h2>Основные направления исследований</h2>
                <div class="research-grid">
                    <div class="research-card">
                        <h3>Сверхбыстрые фотохимические процессы</h3>
                        <p>Исследование процессов в растворах</p>
                    </div>
                    <div class="research-card">
                        <h3>Лазерные импульсы</h3>
                        <p>Влияние характеристик на динамику процессов</p>
                    </div>
                    <div class="research-card">
                        <h3>Фотоиндуцированный перенос</h3>
                        <p>Исследование переноса электрона</p>
                    </div>
                    <div class="research-card">
                        <h3>Молекулярная электроника</h3>
                        <p>Физические основы устройств</p>
                    </div>
                    <div class="research-card">
                        <h3>Молекулярные переключатели</h3>
                        <p>Разработка сенсоров</p>
                    </div>
                    <div class="research-card">
                        <h3>Компьютерное моделирование</h3>
                        <p>Применение в физике</p>
                    </div>
                </div>
            </section>

            <section class="resources-section">
                <h2>Техническое оснащение</h2>
                <div class="resources-list">
                    <div class="resource-item">
                        <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="currentColor" class="bi bi-pc-display-horizontal" viewBox="0 0 16 16">
                            <path d="M1.5 0A1.5 1.5 0 0 0 0 1.5v7A1.5 1.5 0 0 0 1.5 10H6v1H1a1 1 0 0 0-1 1v3a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-3a1 1 0 0 0-1-1h-5v-1h4.5A1.5 1.5 0 0 0 16 8.5v-7A1.5 1.5 0 0 0 14.5 0zm0 1h13a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-.5.5h-13a.5.5 0 0 1-.5-.5v-7a.5.5 0 0 1 .5-.5M12 12.5a.5.5 0 1 1 1 0 .5.5 0 0 1-1 0m2 0a.5.5 0 1 1 1 0 .5.5 0 0 1-1 0M1.5 12h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1 0-1M1 14.25a.25.25 0 0 1 .25-.25h5.5a.25.25 0 1 1 0 .5h-5.5a.25.25 0 0 1-.25-.25"/>
                        </svg>
                        <p style="font-size: 20px">40-ядерный минисуперкомпьютер</p>
                    </div>
                    <div class="resource-item">
                        <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="currentColor" class="bi bi-pc" viewBox="0 0 16 16">
                            <path d="M5 0a1 1 0 0 0-1 1v14a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V1a1 1 0 0 0-1-1zm.5 14a.5.5 0 1 1 0 1 .5.5 0 0 1 0-1m2 0a.5.5 0 1 1 0 1 .5.5 0 0 1 0-1M5 1.5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5M5.5 3h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1 0-1"/>
                        </svg>
                        <p style="font-size: 20px">Современные рабочие станции</p>
                    </div>
                    <div class="resource-item">
                        <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="currentColor" class="bi bi-code-slash" viewBox="0 0 16 16">
                            <path d="M10.478 1.647a.5.5 0 1 0-.956-.294l-4 13a.5.5 0 0 0 .956.294zM4.854 4.146a.5.5 0 0 1 0 .708L1.707 8l3.147 3.146a.5.5 0 0 1-.708.708l-3.5-3.5a.5.5 0 0 1 0-.708l3.5-3.5a.5.5 0 0 1 .708 0m6.292 0a.5.5 0 0 0 0 .708L14.293 8l-3.147 3.146a.5.5 0 0 0 .708.708l3.5-3.5a.5.5 0 0 0 0-.708l-3.5-3.5a.5.5 0 0 0-.708 0"/>
                        </svg>
                        <p style="font-size: 20px">Специализированное ПО для моделирования</p>
                    </div>
                </div>
            </section>
        </div>

@endsection
