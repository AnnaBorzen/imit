@extends('layouts.app')

@section('content')
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{route('app.main')}}">Главная</a></li>
                <li class="breadcrumb-item active" aria-current="page">Контакты</li>
            </ol>
        </nav>
        <h2>Контакты</h2>
    </div>

    <div class="contact-container">
        <div class="contact-header">
            <h2 class="contact-title">Секретариат ИМИТ</h2>
            <div class="contact-divider"></div>
        </div>

        <div class="contact-info">
            <div class="contact-section">
                <div class="contact-icon">
                    <i class="bi bi-geo-alt-fill"></i>
                </div>
                <div class="contact-text">
                    <h3>Адрес</h3>
                    <p>400062, Волгоград, Проспект Университетский, 100</p>
                    <p>Корпус "А", 3-й этаж, аудитория 3-09А</p>
                </div>
            </div>

            <div class="contact-section">
                <div class="contact-icon">
                    <i class="bi bi-telephone-fill"></i>
                </div>
                <div class="contact-text">
                    <h3>Телефон</h3>
                    <p><a href="tel:+78442460261">(8442) 46-02-61</a></p>
                </div>
            </div>

            <div class="contact-section">
                <div class="contact-icon">
                    <i class="bi bi-envelope-fill"></i>
                </div>
                <div class="contact-text">
                    <h3>E-mail</h3>
                    <p><a href="mailto:math@volsu.ru">math@volsu.ru</a></p>
                </div>
            </div>
        </div>

        <div class="contact-maps">
            <div class="map-section">
                <h3>Схема корпусов ВолГУ</h3>
                <div class="map-image">
                    <img src="{{ asset('img/shema_korpusov.jpg') }}" alt="Схема корпусов ВолГУ" class="img-fluid">
                </div>
            </div>

            <div class="map-section">
                <h3>Корпус "К"</h3>
                <div class="map-image">
                    <img src="{{ asset('img/korpus_k.jpg') }}" alt="Корпус К ВолГУ" class="img-fluid">
                </div>
            </div>

            <div class="map-section">
                <h3>Университет на карте</h3>
                <div class="map-embed">
                    <div style="position:relative;overflow:hidden;"><a href="https://yandex.ru/maps/org/volgogradskiy_gosudarstvenny_universitet_priyomnaya_komissiya/1746325501/?utm_medium=mapframe&utm_source=maps" style="color:#eee;font-size:12px;position:absolute;top:0px;">Волгоградский государственный университет. Приёмная комиссия</a><a href="https://yandex.ru/maps/38/volgograd/category/university/184106140/?utm_medium=mapframe&utm_source=maps" style="color:#eee;font-size:12px;position:absolute;top:14px;">ВУЗ в Волгограде</a><iframe src="https://yandex.ru/map-widget/v1/?ll=44.425969%2C48.641346&mode=search&oid=1746325501&ol=biz&sctx=ZAAAAAgBEAAaKAoSCQHcLF4sQkZAESkGSDSBWkhAEhIJTl5kAn6N3z8R41KVtrjGyz8iBgABAgMEBSgKOABAxlVIAWoCcnWdAc3MzD2gAQCoAQC9ATvmk4jCASulg%2BbnBeH8ov4E8L7%2BkwazjNacBMj2n7CnBPyE9%2BPgA%2Bin5qYEuN7J2L8EggIK0LLQvtC70LPRg4oCAJICAJoCDGRlc2t0b3AtbWFwc6oCVDc4Mzc4Njk3OCw2MDAyMjM2LDgzODk2NDY4NDQ3LDIxNDU1NjUyODY5LDgxMTg3NjI5NiwyMzAyMjM1NDYxNzUsNzgzODE5MDA2LDczMjE4NTY4ObACAQ%3D%3D&sll=44.424963%2C48.641346&sspn=0.007545%2C0.003325&text=%D0%B2%D0%BE%D0%BB%D0%B3%D1%83&z=18.03" width="560" height="400" frameborder="1" allowfullscreen="true" style="position:relative;"></iframe></div>
                </div>
            </div>
        </div>
    </div>
@endsection
