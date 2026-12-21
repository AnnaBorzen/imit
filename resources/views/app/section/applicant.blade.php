@extends('layouts.app')

@section('content')
    <div class="container">
        <nav aria-label="breadcrumb" style="margin-top: 30px">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{route('app.main')}}">Главная</a></li>
                <li class="breadcrumb-item active" aria-current="page">Абитуриенту</li>
            </ol>
        </nav>

        <h2>
            <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="currentColor" class="bi bi-book" viewBox="0 0 16 16">
                <path d="M1 2.828c.885-.37 2.154-.769 3.388-.893 1.33-.134 2.458.063 3.112.752v9.746c-.935-.53-2.12-.603-3.213-.493-1.18.12-2.37.461-3.287.811zm7.5-.141c.654-.689 1.782-.886 3.112-.752 1.234.124 2.503.523 3.388.893v9.923c-.918-.35-2.107-.692-3.287-.81-1.094-.111-2.278-.039-3.213.492zM8 1.783C7.015.936 5.587.81 4.287.94c-1.514.153-3.042.672-3.994 1.105A.5.5 0 0 0 0 2.5v11a.5.5 0 0 0 .707.455c.882-.4 2.303-.881 3.68-1.02 1.409-.142 2.59.087 3.223.877a.5.5 0 0 0 .78 0c.633-.79 1.814-1.019 3.222-.877 1.378.139 2.8.62 3.681 1.02A.5.5 0 0 0 16 13.5v-11a.5.5 0 0 0-.293-.455c-.952-.433-2.48-.952-3.994-1.105C10.413.809 8.985.936 8 1.783"/>
            </svg>
            Абитуриенту
        </h2>

        @foreach($info_blocks as  $info_block)
            <div class="alert
            @if($info_block->color == 1)
            alert-danger
            @elseif($info_block->color == 2)
            alert-warning
            @elseif($info_block->color == 3)
            alert-info
            @endif
            d-flex align-items-center">
                @if($info_block->color == 1 || $info_block->color == 2)
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-exclamation-circle" viewBox="0 0 16 16" style="margin-right: 20px">
                        <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
                        <path d="M7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0M7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0z"/>
                    </svg>
                @elseif($info_block->color == 3)
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-info-circle-fill" viewBox="0 0 16 16" style="margin-right: 20px">
                        <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16m.93-9.412-1 4.705c-.07.34.029.533.304.533.194 0 .487-.07.686-.246l-.088.416c-.287.346-.92.598-1.465.598-.703 0-1.002-.422-.808-1.319l.738-3.468c.064-.293.006-.399-.287-.47l-.451-.081.082-.381 2.29-.287zM8 5.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2"/>
                    </svg>
                @endif
                {{$info_block->text}}
            </div>
        @endforeach

        <div>
            <h3>
                <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="currentColor" class="bi bi-info-circle" viewBox="0 0 16 16">
                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
                    <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0"/>
                </svg>
                Направления
            </h3>
        </div>

        <div>
            <div class="accordion" id="accordionPanelsStayOpenExample">
                <div class="accordion-item">
                    <h2 class="accordion-header accordion-header-abitur">
                        <div class="abitur-title-div col-3">
                            <p class="abitur-p">Программная инженерия</p>
                            <p class="abitur-p-2" style="color: #a3a3a3">Бакалавриат</p>
                        </div>
                        <div class="abitur-description-div col-5">
                            <p class="abitur-p-2">Программирование, инженерная подготовка, 3D-технологии и печать, реверс-инжиниринг, робототехника, геоинформационные технологии</p>
                        </div>
                        <div class="abitur-description-div">
                            <img src="{{asset('/img/applicant/Web Developer_Isometric 1.png')}}" alt="">
                        </div>
                        <div class="mob-btn-abitur">
                            <button class="accordion-button accordion-button-abitur" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseOne" aria-controls="panelsStayOpen-collapseOne">
                                Подробнее
                            </button>
                        </div>
                    </h2>
                    <div id="panelsStayOpen-collapseOne" class="accordion-collapse collapse show">
                        <div class="accordion-body applicant-info-block">
                            <div class="applicant-info-block-div">
                                <div class="applicant-info-item">
                                    <div class="applicant-info-block-div-h">Набор на бюджет</div>
                                    <hr>
                                    <div>
                                        По данному направлению на бюджет в рамках общего конкурса осуществляется многопрофильный набор
                                        (в рамках конкурсной группы Информатика и вычислительная техника, состоящей из следующих направлений
                                        подготовки:
                                        <ul>
                                            <li>09.03.04 Программная инженерия</li>
                                            <li>09.03.01 Информатика и вычислительная техника</li>
                                        </ul>
                                        Всего в конкурсной группе 170 бюджетных мест, в т.ч. на данном направлении подготовки: 142 места.
                                    </div>
                                </div>
                                <div class="applicant-info-item">
                                    <div class="applicant-info-block-div-h">Вступительные испытания и мин. баллы</div>
                                    <hr>
                                    <div>
                                        <p>обязательные ЕГЭ: математика (профильный уровень, 40), русский язык (40) и один ЕГЭ на выбор поступающего
                                            из списка: физика (39), информатика и ИКТ (44);
                                        </p>
                                        <p>при поступлении на базе СПО (после колледжа, техникума и др.)
                                            как вариант доступна замена ЕГЭ на сдачу в ВолГУ следующих обязательных экзаменов:
                                            русский язык (40), основы математики (40) и одного экзамена на выбор поступающего
                                            из списка: основы информатики (44), основы физики (39)
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="applicant-info-block-div">
                                <div class="applicant-info-item">
                                    <div class="applicant-info-block-div-h">Прием на платной основе</div>
                                    <hr>
                                    <div>
                                        Для очного отделения: 10 мест
                                        <p>Стоимость обучения в 2025 году станет известна 20 июня 2025 года. Стоимость обучения в 2024
                                            году была: 154 000 рублей.</p>
                                    </div>
                                </div>
                                <div class="applicant-info-item">
                                    <div class="applicant-info-block-div-h">Баллы последних зачисленных на бюджет:</div>
                                    <hr>
                                    <div>
                                        <ul>
                                            <li>В 2024 году - 183 балла</li>
                                            <li>В 2023 году - 183 балла</li>
                                            <li> В 2022 году - 183 балла</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header accordion-header-abitur">
                        <div class="abitur-title-div col-3">
                            <p class="abitur-p">Информатика и вычислительная техника</p>
                            <p class="abitur-p-2" style="color: #a3a3a3">Бакалавриат</p>
                        </div>
                        <div class="abitur-description-div col-5">
                            <p class="abitur-p-2">Программирование, инженерная подготовка, 3D-технологии и печать, реверс-инжиниринг, робототехника, геоинформационные технологии</p>
                        </div>
                        <div class="abitur-description-div">
                            <img src="{{asset('/img/applicant/ivt.png')}}" alt="">
                        </div>
                        <div class="mob-btn-abitur">
                            <button class="accordion-button accordion-button-abitur" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseTwo" aria-controls="panelsStayOpen-collapseTwo">
                                Подробнее
                            </button>
                        </div>
                    </h2>
                    <div id="panelsStayOpen-collapseTwo" class="accordion-collapse collapse">
                        <div class="accordion-body applicant-info-block">
                            <div class="applicant-info-block-div">
                                <div class="applicant-info-item">
                                    <div class="applicant-info-block-div-h">Набор на бюджет</div>
                                    <hr>
                                    <div>
                                        По данному направлению на бюджет в рамках общего конкурса осуществляется многопрофильный набор
                                        (в рамках конкурсной группы Информатика и вычислительная техника, состоящей из следующих направлений
                                        подготовки:
                                        <ul>
                                            <li>09.03.04 Программная инженерия</li>
                                            <li>09.03.01 Информатика и вычислительная техника</li>
                                        </ul>
                                        Всего в конкурсной группе 170 бюджетных мест, в т.ч. на
                                        данном направлении подготовки: 28 мест.
                                    </div>
                                </div>
                                <div class="applicant-info-item">
                                    <div class="applicant-info-block-div-h">Вступительные испытания и мин. баллы</div>
                                    <hr>
                                    <div>
                                        <p>
                                            обязательные ЕГЭ: математика (профильный уровень, 40), русский язык (40) и
                                            один ЕГЭ на выбор поступающего из списка: физика (39), информатика и ИКТ (44);
                                        </p>
                                        <p>
                                            при поступлении на базе СПО (после колледжа, техникума и др.) как вариант доступна замена
                                            ЕГЭ на сдачу в ВолГУ следующих обязательных экзаменов: русский язык (40), основы математики
                                            (40) и одного экзамена на выбор поступающего из списка: основы информатики (44), основы физики
                                            (39)
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="applicant-info-block-div">
                                <div class="applicant-info-item">
                                    <div class="applicant-info-block-div-h">Прием на платной основе</div>
                                    <hr>
                                    <div>
                                        Для очного отделения: 10 мест
                                        <p>Стоимость обучения в 2025 году станет известна 20 июня 2025 года. Стоимость обучения в 2024
                                            году была: 156 000 рублей.</p>
                                    </div>
                                </div>
                                <div class="applicant-info-item">
                                    <div class="applicant-info-block-div-h">Баллы последних зачисленных на бюджет:</div>
                                    <hr>
                                    <div>
                                        <ul>
                                            <li>В 2024 году - 183 балла</li>
                                            <li>В 2023 году - 183 балла</li>
                                            <li> В 2022 году - 183 балла</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header accordion-header-abitur">
                        <div class="abitur-title-div col-3">
                            <p class="abitur-p">Фотоника и оптоинформатика</p>
                            <p class="abitur-p-2" style="color: #a3a3a3">Бакалавриат</p>
                        </div>
                        <div class="abitur-description-div col-5">
                            <p class="abitur-p-2">Программирование (на примере задач в области
                                физики), усиленная инженерная подготовка, лазерная техника, биоинженерные технологии</p>
                        </div>
                        <div class="abitur-description-div">
                            <img src="{{asset('/img/applicant/foton.png')}}" alt="">
                        </div>
                        <div class="mob-btn-abitur">
                            <button class="accordion-button accordion-button-abitur" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseThree" aria-controls="panelsStayOpen-collapseThree">
                                Подробнее
                            </button>
                        </div>
                    </h2>
                    <div id="panelsStayOpen-collapseThree" class="accordion-collapse collapse">
                        <div class="accordion-body applicant-info-block">
                            <div class="applicant-info-block-div">
                                <div class="applicant-info-item">
                                    <div class="applicant-info-block-div-h">Набор на бюджет</div>
                                    <hr>
                                    <div>
                                        Для очного отделения: 16 мест
                                    </div>
                                </div>
                                <div class="applicant-info-item">
                                    <div class="applicant-info-block-div-h">Вступительные испытания и мин. баллы</div>
                                    <hr>
                                    <div>
                                        <p>
                                            обязательные ЕГЭ: математика (профильный уровень, 40), русский язык (40) и
                                            один ЕГЭ на выбор поступающего из списка: физика (39), информатика и ИКТ (44);
                                        </p>
                                        <p>
                                            при поступлении на базе СПО (после колледжа, техникума и др.) как вариант доступна замена
                                            ЕГЭ на сдачу в ВолГУ следующих обязательных экзаменов: русский язык (40), основы математики
                                            (40) и одного экзамена на выбор поступающего из списка: основы информатики (44), основы физики
                                            (39)
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="applicant-info-block-div">
                                <div class="applicant-info-item">
                                    <div class="applicant-info-block-div-h">Прием на платной основе</div>
                                    <hr>
                                    <div>
                                        Для очного отделения: 10 мест
                                        <p>Стоимость обучения в 2025 году станет известна 20 июня 2025 года. Стоимость обучения в 2024
                                            году была: 154 000 рублей.</p>
                                    </div>
                                </div>
                                <div class="applicant-info-item">
                                    <div class="applicant-info-block-div-h">Баллы последних зачисленных на бюджет:</div>
                                    <hr>
                                    <div>
                                        <ul>
                                            <li>В 2024 году - 140 балла</li>
                                            <li>В 2023 году - 161 балла</li>
                                            <li> В 2022 году - 149 балла</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header accordion-header-abitur">
                        <div class="abitur-title-div col-3">
                            <p class="abitur-p">Математика и компьютерные науки</p>
                            <p class="abitur-p-2" style="color: #a3a3a3">Бакалавриат</p>
                        </div>
                        <div class="abitur-description-div col-5">
                            <p class="abitur-p-2">Программирование, фундаментальная математическая
                                и алгоритмическая подготовка, математическое моделирование</p>
                        </div>
                        <div class="abitur-description-div">
                            <img src="{{asset('/img/applicant/mkn.png')}}" alt="">
                        </div>
                        <div class="mob-btn-abitur">
                            <button class="accordion-button accordion-button-abitur" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapse4" aria-controls="panelsStayOpen-collapse4">
                                Подробнее
                            </button>
                        </div>
                    </h2>
                    <div id="panelsStayOpen-collapse4" class="accordion-collapse collapse">
                        <div class="accordion-body applicant-info-block">
                            <div class="applicant-info-block-div">
                                <div class="applicant-info-item">
                                    <div class="applicant-info-block-div-h">Набор на бюджет</div>
                                    <hr>
                                    <div>
                                        По данному направлению на бюджет в рамках общего конкурса осуществляется многопрофильный набор
                                        (в рамках конкурсной группы Компьютерные и информационные науки, состоящей из следующих
                                        направлений подготовки:
                                        <ul>
                                            <li> 01.03.05 Математика и компьютерные науки </li>
                                            <li> 02.03.03 Математическое
                                                обеспечение и администрирование информационных систем</li>
                                        </ul>
                                        Всего в конкурсной группе 112 бюджетных
                                        мест, в т.ч. на данном направлении подготовки: 27 мест.
                                    </div>
                                </div>
                                <div class="applicant-info-item">
                                    <div class="applicant-info-block-div-h">Вступительные испытания и мин. баллы</div>
                                    <hr>
                                    <div>
                                        <p>
                                            обязательные ЕГЭ: математика (профильный уровень, 40), русский язык (40) и один ЕГЭ на выбор поступающего из списка: физика (39), информатика и ИКТ (44)
                                        </p>
                                        <p>
                                            при поступлении на базе СПО (после колледжа, техникума и др.) как вариант доступна замена
                                            ЕГЭ на сдачу в ВолГУ следующих обязательных экзаменов: русский язык (40), основы математики
                                            (40) и одного экзамена на выбор поступающего из списка: основы информатики (44), основы физики
                                            (39)
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="applicant-info-block-div">
                                <div class="applicant-info-item">
                                    <div class="applicant-info-block-div-h">Прием на платной основе</div>
                                    <hr>
                                    <div>
                                        Для очного отделения: 10 мест
                                        <p>Стоимость обучения в 2025 году станет известна 20 июня 2025 года. Стоимость обучения в 2024
                                            году была: 177 000 рублей.</p>
                                    </div>
                                </div>
                                <div class="applicant-info-item">
                                    <div class="applicant-info-block-div-h">Баллы последних зачисленных на бюджет:</div>
                                    <hr>
                                    <div>
                                        <ul>
                                            <li>В 2024 году - 175 балла</li>
                                            <li>В 2023 году - 179 балла</li>
                                            <li> В 2022 году - 166 балла</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header accordion-header-abitur">
                        <div class="abitur-title-div col-3">
                            <p class="abitur-p">Математическое обеспечение и администрирование информационных систем</p>
                            <p class="abitur-p-2" style="color: #a3a3a3">Бакалавриат</p>
                        </div>
                        <div class="abitur-description-div col-5">
                            <p class="abitur-p-2">Программирование, фундаментальная математическая
                                и алгоритмическая подготовка, 3D-графика (моделирование и анимация)</p>
                        </div>
                        <div class="abitur-description-div">
                            <img src="{{asset('/img/applicant/most.png')}}" alt="">
                        </div>
                        <div class="mob-btn-abitur">
                            <button class="accordion-button accordion-button-abitur" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapse5" aria-controls="panelsStayOpen-collapse5">
                                Подробнее
                            </button>
                        </div>
                    </h2>
                    <div id="panelsStayOpen-collapse5" class="accordion-collapse collapse">
                        <div class="accordion-body applicant-info-block">
                            <div class="applicant-info-block-div">
                                <div class="applicant-info-item">
                                    <div class="applicant-info-block-div-h">Набор на бюджет</div>
                                    <hr>
                                    <div>
                                        По данному направлению на бюджет в рамках общего конкурса осуществляется многопрофильный набор
                                        (в рамках конкурсной группы Компьютерные и информационные науки, состоящей из следующих
                                        направлений подготовки:
                                        <ul>
                                            <li> 01.03.05 Математика и компьютерные науки </li>
                                            <li> 02.03.03 Математическое
                                                обеспечение и администрирование информационных систем</li>
                                        </ul>
                                        Всего в конкурсной группе 112 бюджетных мест, в т.ч. на данном направлении подготовки: 85 мест.
                                    </div>
                                </div>
                                <div class="applicant-info-item">
                                    <div class="applicant-info-block-div-h">Вступительные испытания и мин. баллы</div>
                                    <hr>
                                    <div>
                                        <p>
                                            обязательные ЕГЭ: математика (профильный уровень, 40), русский язык (40) и один ЕГЭ на выбор поступающего из списка: физика (39), информатика и ИКТ (44)
                                        </p>
                                        <p>
                                            при поступлении на базе СПО (после колледжа, техникума и др.) как вариант доступна замена
                                            ЕГЭ на сдачу в ВолГУ следующих обязательных экзаменов: русский язык (40), основы математики
                                            (40) и одного экзамена на выбор поступающего из списка: основы информатики (44), основы физики
                                            (39)
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="applicant-info-block-div">
                                <div class="applicant-info-item">
                                    <div class="applicant-info-block-div-h">Прием на платной основе</div>
                                    <hr>
                                    <div>
                                        Для очного отделения: 10 мест
                                        <p>Стоимость обучения в 2025 году станет известна 20 июня 2025 года. Стоимость обучения в 2024
                                            году была: 177 000 рублей.</p>
                                    </div>
                                </div>
                                <div class="applicant-info-item">
                                    <div class="applicant-info-block-div-h">Баллы последних зачисленных на бюджет:</div>
                                    <hr>
                                    <div>
                                        <ul>
                                            <li>В 2024 году - 175 балла</li>
                                            <li>В 2023 году - 179 балла</li>
                                            <li> В 2022 году - 166 балла</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header accordion-header-abitur">
                        <div class="abitur-title-div col-3">
                            <p class="abitur-p">Прикладная математика и информатика</p>
                            <p class="abitur-p-2" style="color: #a3a3a3">Бакалавриат</p>
                        </div>
                        <div class="abitur-description-div col-5">
                            <p class="abitur-p-2">Программирование, фундаментальная математическая
                                и алгоритмическая подготовка, машинное обучение, нейронные сети, BIGDATA</p>
                        </div>
                        <div class="abitur-description-div">
                            <img src="{{asset('/img/applicant/pmi.png')}}" alt="">
                        </div>
                        <div class="mob-btn-abitur">
                            <button class="accordion-button accordion-button-abitur" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapse6" aria-controls="panelsStayOpen-collapse6">
                                Подробнее
                            </button>
                        </div>
                    </h2>
                    <div id="panelsStayOpen-collapse6" class="accordion-collapse collapse">
                        <div class="accordion-body applicant-info-block">
                            <div class="applicant-info-block-div">
                                <div class="applicant-info-item">
                                    <div class="applicant-info-block-div-h">Набор на бюджет</div>
                                    <hr>
                                    <div>
                                        Для очного отделения: 75 мест
                                    </div>
                                </div>
                                <div class="applicant-info-item">
                                    <div class="applicant-info-block-div-h">Вступительные испытания и мин. баллы</div>
                                    <hr>
                                    <div>
                                        <p>
                                            обязательные ЕГЭ: математика (профильный уровень, 40), русский язык (40) и один ЕГЭ на выбор поступающего из списка: физика (39), информатика и ИКТ (44)
                                        </p>
                                        <p>
                                            при поступлении на базе СПО (после колледжа, техникума и др.) как вариант доступна замена
                                            ЕГЭ на сдачу в ВолГУ следующих обязательных экзаменов: русский язык (40), основы математики
                                            (40) и одного экзамена на выбор поступающего из списка: основы информатики (44), основы физики
                                            (39)
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="applicant-info-block-div">
                                <div class="applicant-info-item">
                                    <div class="applicant-info-block-div-h">Прием на платной основе</div>
                                    <hr>
                                    <div>
                                        Для очного отделения: 10 мест
                                        <p>Стоимость обучения в 2025 году станет известна 20 июня 2025 года. Стоимость обучения в 2024
                                            году была: 144 000 рублей.</p>
                                    </div>
                                </div>
                                <div class="applicant-info-item">
                                    <div class="applicant-info-block-div-h">Баллы последних зачисленных на бюджет:</div>
                                    <hr>
                                    <div>
                                        <ul>
                                            <li>В 2024 году - 209 балла</li>
                                            <li>В 2023 году - 213 балла</li>
                                            <li> В 2022 году - 183 балла</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header accordion-header-abitur">
                        <div class="abitur-title-div col-3">
                            <p class="abitur-p">Радиотехника</p>
                            <p class="abitur-p-2" style="color: #a3a3a3">Бакалавриат</p>
                        </div>
                        <div class="abitur-description-div col-5">
                            <p class="abitur-p-2">Программирование (на примере задач в области физики),
                                усиленная инженерная подготовка, связь и телекоммуникации, робототехника</p>
                        </div>
                        <div class="abitur-description-div">
                            <img src="{{asset('/img/applicant/radt.png')}}" alt="">
                        </div>
                        <div class="mob-btn-abitur">
                            <button class="accordion-button accordion-button-abitur" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapse7" aria-controls="panelsStayOpen-collapse7">
                                Подробнее
                            </button>
                        </div>
                    </h2>
                    <div id="panelsStayOpen-collapse7" class="accordion-collapse collapse">
                        <div class="accordion-body applicant-info-block">
                            <div class="applicant-info-block-div">
                                <div class="applicant-info-item">
                                    <div class="applicant-info-block-div-h">Набор на бюджет</div>
                                    <hr>
                                    <div>
                                        Для очного отделения: 57 мест
                                    </div>
                                </div>
                                <div class="applicant-info-item">
                                    <div class="applicant-info-block-div-h">Вступительные испытания и мин. баллы</div>
                                    <hr>
                                    <div>
                                        <p>
                                            обязательные ЕГЭ: математика (профильный уровень, 40), русский язык (40) и один ЕГЭ на выбор поступающего из списка: физика (39), информатика и ИКТ (44)
                                        </p>
                                        <p>
                                            при поступлении на базе СПО (после колледжа, техникума и др.) как вариант доступна замена
                                            ЕГЭ на сдачу в ВолГУ следующих обязательных экзаменов: русский язык (40), основы математики
                                            (40) и одного экзамена на выбор поступающего из списка: основы информатики (44), основы физики
                                            (39)
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="applicant-info-block-div">
                                <div class="applicant-info-item">
                                    <div class="applicant-info-block-div-h">Прием на платной основе</div>
                                    <hr>
                                    <div>
                                        Для очного отделения: 10 мест
                                        <p>Стоимость обучения в 2025 году станет известна 20 июня 2025 года. Стоимость обучения в 2024
                                            году была: 164 000 рублей.</p>
                                    </div>
                                </div>
                                <div class="applicant-info-item">
{{--                                    <div class="applicant-info-block-div-h">Баллы последних зачисленных на бюджет:</div>--}}
{{--                                    <hr>--}}
{{--                                    <div>--}}
{{--                                        <ul>--}}
{{--                                            <li>В 2024 году - 209 балла</li>--}}
{{--                                            <li>В 2023 году - 213 балла</li>--}}
{{--                                            <li> В 2022 году - 183 балла</li>--}}
{{--                                        </ul>--}}
{{--                                    </div>--}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header accordion-header-abitur">
                        <div class="abitur-title-div col-3">
                            <p class="abitur-p">Радиофизика</p>
                            <p class="abitur-p-2" style="color: #a3a3a3">Бакалавриат</p>
                        </div>
                        <div class="abitur-description-div col-5">
                            <p class="abitur-p-2">Программирование (на примере задач в области физики),усиленная инженерная подготовка, связь и телекоммуникации, робототехника</p>
                        </div>
                        <div class="abitur-description-div">
                            <img src="{{asset('/img/applicant/radf.png')}}" alt="">
                        </div>
                        <div class="mob-btn-abitur">
                            <button class="accordion-button accordion-button-abitur" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapse8" aria-controls="panelsStayOpen-collapse8">
                                Подробнее
                            </button>
                        </div>
                    </h2>
                    <div id="panelsStayOpen-collapse8" class="accordion-collapse collapse">
                        <div class="accordion-body applicant-info-block">
                            <div class="applicant-info-block-div">
                                <div class="applicant-info-item">
                                    <div class="applicant-info-block-div-h">Набор на бюджет</div>
                                    <hr>
                                    <div>
                                        По данному направлению на бюджет в рамках общего конкурса осуществляется многопрофильный набор
                                        (в рамках конкурсной группы Физика и астрономия, состоящей из следующих направлений подготовки:
                                        <ul>
                                            <li>03.03.01 Прикладные математика и физика</li>
                                            <li>01.03.02 Прикладная математика и информатика</li>
                                            <li>03.03.03 Радиофизика</li>
                                            <li>09.03.01 Информатика и вычислительная техника</li>
                                        </ul>
                                        Всего в конкурсной группе 77 бюджетных мест, в т.ч. на данном направлении подготовки: 27 мест.
                                    </div>
                                </div>
                                <div class="applicant-info-item">
                                    <div class="applicant-info-block-div-h">Вступительные испытания и мин. баллы</div>
                                    <hr>
                                    <div>
                                        <p>
                                            обязательные ЕГЭ: математика (профильный уровень, 40), русский язык (40) и один ЕГЭ на выбор поступающего из списка: физика (39), информатика и ИКТ (44)
                                        </p>
                                        <p>
                                            при поступлении на базе СПО (после колледжа, техникума и др.) как вариант доступна замена
                                            ЕГЭ на сдачу в ВолГУ следующих обязательных экзаменов: русский язык (40), основы математики
                                            (40) и одного экзамена на выбор поступающего из списка: основы информатики (44), основы физики
                                            (39)
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="applicant-info-block-div">
                                <div class="applicant-info-item">
                                    <div class="applicant-info-block-div-h">Прием на платной основе</div>
                                    <hr>
                                    <div>
                                        Для очного отделения: 10 мест
                                        <p>Стоимость обучения в 2025 году станет известна 20 июня 2025 года. Стоимость обучения в 2024
                                            году была: 154 000 рублей.</p>
                                    </div>
                                </div>
                                <div class="applicant-info-item">
                                    {{--                                    <div class="applicant-info-block-div-h">Баллы последних зачисленных на бюджет:</div>--}}
                                    {{--                                    <hr>--}}
                                    {{--                                    <div>--}}
                                    {{--                                        <ul>--}}
                                    {{--                                            <li>В 2024 году - 209 балла</li>--}}
                                    {{--                                            <li>В 2023 году - 213 балла</li>--}}
                                    {{--                                            <li> В 2022 году - 183 балла</li>--}}
                                    {{--                                        </ul>--}}
                                    {{--                                    </div>--}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header accordion-header-abitur">
                        <div class="abitur-title-div col-3">
                            <p class="abitur-p">Прикладные математика и физика</p>
                            <p class="abitur-p-2">Баклавариат</p>
                        </div>
                        <div class="abitur-description-div col-5">
                            <p class="abitur-p-2">Программирование (на примере задач в области физики),
                                усиленная инженерная подготовка, квантовые вычисления</p>
                        </div>
                        <div class="abitur-description-div">
                            <img src="{{asset('/img/applicant/pmf.png')}}" alt="">
                        </div>
                        <div class="mob-btn-abitur">
                            <button class="accordion-button accordion-button-abitur" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapse9" aria-controls="panelsStayOpen-collapse9">
                                Подробнее
                            </button>
                        </div>
                    </h2>
                    <div id="panelsStayOpen-collapse9" class="accordion-collapse collapse">
                        <div class="accordion-body applicant-info-block">
                            <div class="applicant-info-block-div">
                                <div class="applicant-info-item">
                                    <div class="applicant-info-block-div-h">Набор на бюджет</div>
                                    <hr>
                                    <div>
                                        По данному направлению на бюджет в рамках общего конкурса осуществляется многопрофильный набор
                                        (в рамках конкурсной группы Физика и астрономия, состоящей из следующих направлений подготовки:
                                        <ul>
                                            <li>03.03.01 Прикладные математика и физика</li>
                                            <li>01.03.02 Прикладная математика и информатика</li>
                                            <li>03.03.03 Радиофизика</li>
                                            <li>09.03.01 Информатика и вычислительная техника</li>
                                        </ul>
                                        Всего в конкурсной группе 77 бюджетных мест, в т.ч. на данном направлении подготовки: 50 мест.
                                    </div>
                                </div>
                                <div class="applicant-info-item">
                                    <div class="applicant-info-block-div-h">Вступительные испытания и мин. баллы</div>
                                    <hr>
                                    <div>
                                        <p>
                                            обязательные ЕГЭ: математика (профильный уровень, 40), русский язык (40) и один ЕГЭ на выбор поступающего из списка: физика (39), информатика и ИКТ (44)
                                        </p>
                                        <p>
                                            при поступлении на базе СПО (после колледжа, техникума и др.) как вариант доступна замена
                                            ЕГЭ на сдачу в ВолГУ следующих обязательных экзаменов: русский язык (40), основы математики
                                            (40) и одного экзамена на выбор поступающего из списка: основы информатики (44), основы физики
                                            (39)
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="applicant-info-block-div">
                                <div class="applicant-info-item">
                                    <div class="applicant-info-block-div-h">Прием на платной основе</div>
                                    <hr>
                                    <div>
                                        Для очного отделения: 10 мест
                                        <p>Стоимость обучения в 2025 году станет известна 20 июня 2025 года. Стоимость обучения в 2024
                                            году была: 154 000 рублей.</p>
                                    </div>
                                </div>
                                <div class="applicant-info-item">
                                    {{--                                    <div class="applicant-info-block-div-h">Баллы последних зачисленных на бюджет:</div>--}}
                                    {{--                                    <hr>--}}
                                    {{--                                    <div>--}}
                                    {{--                                        <ul>--}}
                                    {{--                                            <li>В 2024 году - 209 балла</li>--}}
                                    {{--                                            <li>В 2023 году - 213 балла</li>--}}
                                    {{--                                            <li> В 2022 году - 183 балла</li>--}}
                                    {{--                                        </ul>--}}
                                    {{--                                    </div>--}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div>
            <h3>
                <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="currentColor" class="bi bi-info-circle" viewBox="0 0 16 16">
                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
                    <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0"/>
                </svg>
                Подача документов
            </h3>
            <div class="abitur-doc">
                <img src="{{ asset('img/documents-abitur.png') }}" alt="">
            </div>
            <div class="abitur-doc-mobile">
                <img src="{{ asset('img/mobile-sp.png') }}" alt="" width="340">
            </div>
        </div>

        <div>
            <h3>
                <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="currentColor" class="bi bi-info-circle" viewBox="0 0 16 16">
                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
                    <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0"/>
                </svg>
                Работа приемной комиссии
            </h3>
            <div class="work-priem">
                <div style="position:relative;overflow:hidden;"><a href="https://yandex.ru/maps/org/volgogradskiy_gosudarstvenny_universitet_priyomnaya_komissiya/1746325501/?utm_medium=mapframe&utm_source=maps" style="color:#eee;font-size:12px;position:absolute;top:0px;">Волгоградский государственный университет. Приёмная комиссия</a><a href="https://yandex.ru/maps/38/volgograd/category/university/184106140/?utm_medium=mapframe&utm_source=maps" style="color:#eee;font-size:12px;position:absolute;top:14px;">ВУЗ в Волгограде</a><iframe src="https://yandex.ru/map-widget/v1/?ll=44.425969%2C48.641346&mode=search&oid=1746325501&ol=biz&sctx=ZAAAAAgBEAAaKAoSCQHcLF4sQkZAESkGSDSBWkhAEhIJTl5kAn6N3z8R41KVtrjGyz8iBgABAgMEBSgKOABAxlVIAWoCcnWdAc3MzD2gAQCoAQC9ATvmk4jCASulg%2BbnBeH8ov4E8L7%2BkwazjNacBMj2n7CnBPyE9%2BPgA%2Bin5qYEuN7J2L8EggIK0LLQvtC70LPRg4oCAJICAJoCDGRlc2t0b3AtbWFwc6oCVDc4Mzc4Njk3OCw2MDAyMjM2LDgzODk2NDY4NDQ3LDIxNDU1NjUyODY5LDgxMTg3NjI5NiwyMzAyMjM1NDYxNzUsNzgzODE5MDA2LDczMjE4NTY4ObACAQ%3D%3D&sll=44.424963%2C48.641346&sspn=0.007545%2C0.003325&text=%D0%B2%D0%BE%D0%BB%D0%B3%D1%83&z=18.03" width="560" height="400" frameborder="1" allowfullscreen="true" style="position:relative;"></iframe></div>
                <img src="{{asset('/img/applicant/priem.png')}}" alt="" class="work-priem-img">
            </div>
        </div>
    </div>
@endsection
