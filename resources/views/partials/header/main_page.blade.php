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
                            Курсы валют
                        </div>

                        <div class="lk">
                            <a href="{{ route('login') }}">Личный кабинет<i></i></a>
                        </div>
                    </div>

                    <div class="nav">
                        <ul>
                            <li>
                                <a href="#">Авто из Японии</a>
                            </li>
                            <li>
                                <a href="#">Отзывы</a>
                            </li>
                            <li>
                                <a href="#">Внесение депозита</a>
                            </li>
                            <li>
                                <a href="#">Доставка по РФ</a>
                            </li>
                            <li>
                                <a href="#">Контакты</a>
                            </li>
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
                        <a href="#">Заказать звонок</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
