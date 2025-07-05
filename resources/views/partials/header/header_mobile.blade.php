<section id="header_mobile">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="menu_container">
                    <div class="logo">
                        <a href="{{ route('site.pages.index') }}"><img src="{{ asset('site/img/logo.svg') }}" alt="logo"></a>
                    </div>
                    <div class="phone">
                        <div class="number">
                            <img src="{{ asset('site/img/phone.svg') }}" alt="phone">
                            <a href="tel:88003017770">8 800 301-77-70</a>
                        </div>
                        <span>звонок бесплатный</span>
                    </div>
                    <a href="#" class="mobile_menu"><i></i></a>
                </div>

                <div class="mobile_menu_container">
                    <div class="mobile_menu_content">
                        <div class="logo">
                            <a href="{{ route('site.pages.index') }}"><img src="{{ asset('site/img/logo.svg') }}" alt="logo"> </a>
                        </div>
                        <ul>
                            <li><a href="https://auc.narodnyyavto.ru/" target="_blank">Авто из Япония</a></li>
                            <li><a href="{{ route('pages.show', 'dostavka-avto-po-rf') }}">Доставка авто по РФ</a></li>
                            <li><a href="{{ route('news.index') }}">Новости</a></li>
                            <li><a href="{{ route('reviews.index') }}">Отзывы</a></li>
                            <li><a href="{{ route('pages.show', 'dogovora') }}">Договора</a></li>
                            <li><a href="{{ route('pages.show', 'vnesenie-depozita') }}">Внесение депозита</a></li>
                            <li><a href="{{ route('pages.show', 'contacts') }}">Контакты</a></li>
                        </ul>
                        <ul>
                            <li><a href="#">Часто задаваемые Вопросы</a></li>
                            <li><a href="{{ route('pages.show', 'karta-dvizheniya-sudov') }}">Карта движения судов</a></li>
                            <li><a href="{{ route('pages.show', 'raspisanie-reysov') }}">Расписание рейсов</a></li>
                            <li><a href="{{ route('pages.show', 'stavki-tamozhennyh-poshlin') }}">Ставки таможенных пошлин</a></li>
                            <li><a href="{{ route('pages.show', 'optimalnye-usloviya-dlya-biznesa-partnerov') }}">Оптимальные условия для бизнеса партнеров</a></li>
                            <li><a href="{{ route('pages.show', 'rabota-ofisa') }}">Работа офиса</a></li>
                            <li><a href="https://www.vl.ru/dengi/" target="_blank">Курсы валют</a></li>
                        </ul>
                        <div class="lk">
                            @if (auth()->check())
                                <a href="{{ route('profile.profile') }}">{{ __('locallang.profile') }}<i></i></a>
                            @else
                                <a href="{{ route('login') }}">{{ __('locallang.lk') }}<i></i></a>
                            @endif
                        </div>
                        <div class="socseti">
                            <a class="tg" href="#"><i></i></a>
                            <a class="wa" href="#"><i></i></a>
                            <a class="vk" href="#"><i></i></a>
                            <a class="rt" href="#"><i></i></a>
                            <a class="yt" href="#"><i></i></a>
                        </div>
                        <div class="head_btn">
                            <a href="#">Заказать звонок</a>
                        </div>
                    </div>
                </div>
                <div class="mobile_menu_overlay"></div>
            </div>
        </div>
    </div>
</section>
