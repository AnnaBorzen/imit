<footer>
    <div class="container">
        <div class="row mobile-footer">
        <div class="col-4 mobile-footer-col">
            <img src="{{ asset('img/img-footer.png') }}" alt="">
            <p>@ 2000-2024 Волгоградский государственный университет   Адрес: 400062, г. Волгоград, пр-т Университеский, 100</p>
        </div>
        <div class="col-4 mobile-footer-col">
            <p>Информация</p>
            <ul class="footer-list">
                <li><a href="{{route('app.info')}}" class="footer-link">О нас</a></li>
                <li><a href="{{route('app.students')}}" class="footer-link">Расписание</a></li>
                <li><a href="{{ route('app.news') }}" class="footer-link">Новости</a></li>
                <li><a href="{{ route('app.journal') }}" class="footer-link">Журнал</a></li>
            </ul>
        </div>
        <div class="col-4 mobile-footer-col">
            <p>Полезные ссылки</p>
            <ul class="footer-list">
                <li><a href="" class="footer-link">ВолГУ</a></li>
                <li><a href="" class="footer-link">Пользовательское   соглашение</a></li>
                <li><a href="{{route('app.contact')}}" class="footer-link">Контакты</a></li>
            </ul>
        </div>
{{--        <div class="col-3 mobile-footer-col">--}}
{{--            <p>Новостная рассылка</p>--}}
{{--            <p>Хотите получать уведомления о новостях и статьях? Подпишитесь на новостную рассылку.</p>--}}
{{--            <div class="input-group mb-3">--}}
{{--                <input type="text" class="form-control" placeholder="Email" aria-label="Email" aria-describedby="button-addon2">--}}
{{--                <button class="btn btn-primary btn-bd-primary" type="button" id="button-addon2">Отправить</button>--}}
{{--            </div>--}}
{{--        </div>--}}
    </div>
    </div>

    <hr>

    <p style="text-align: center">ВолГУ ИМИТ 2024</p>

</footer>
