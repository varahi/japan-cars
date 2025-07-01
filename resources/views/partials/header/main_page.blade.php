<header class="{{ $class }}">
    <div class="container">
        <div class="row">
            <div class="header">
                <div class="logo">
                    <a href="{{ route('home') }}"><img src="{{ asset('site/img/logo.svg') }}" alt="logo"></a>
                </div>

                <div class="head_center">
                    <div class="head_info">
                        <div class="choice_city">
                            <span>Ваш город: </span>
                            <select>
                                <option value="vladivostok" selected>Владивосток</option>
                                <option value="moscow">Москва</option>
                            </select>
                        </div>
                        <div class="socseti">
                            <a class="tg" href="#"><i></i></a>
                            <a class="wa" href="#"><i></i></a>
                            <a class="vk" href="#"><i></i></a>
                            <a class="rt" href="#"><i></i></a>
                            <a class="yt" href="#"><i></i></a>
                        </div>
                        <div class="currencies">
                            <button id="currencies">Курсы валют</button>
                        </div>
                        <div class="lk">
                            @if (auth()->check())
                                <a href="{{ route('profile.profile') }}">{{ __('locallang.profile') }}<i></i></a>
                            @else
                                <a href="{{ route('login') }}">{{ __('locallang.lk') }}<i></i></a>
                            @endif
                        </div>
                    </div>
                    <div class="nav">
                        <ul>
                            <li><a href="https://auc.narodnyyavto.ru/" target="_blank">Авто из Японии</a></li>
{{--                            <li><a href="{{ route('pages.show', 'avto-iz-yaponii') }}">Авто из Японии</a></li>--}}
                            <li><a href="{{ route('reviews.index') }}">Отзывы</a></li>
                            <li><a href="{{ route('pages.show', 'vnesenie-depozita') }}">Внесение депозита</a></li>
                            <li><a href="{{ route('pages.show', 'dostavka-avto-po-rf') }}">Доставка по РФ</a></li>
                            <li><a href="{{ route('pages.show', 'contacts') }}">Контакты</a></li>
                        </ul>
                    </div>
                </div>

                <div class="contacts">
                    <div class="phone">
                        <div class="number">
                            <img src="{{ asset('site/img/phone.svg') }}" alt="">
                            <a href="tel:88003017770">8 800 301-77-70</a>
                        </div>
                        <span>звонок бесплатный</span>
                    </div>
                    <div class="head_btn">
                        <button id="backcall">Заказать звонок</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
