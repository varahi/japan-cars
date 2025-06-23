@extends('layouts.app')

@section('content')
    <section id="content_page">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="title_block">
                        <h2>Регистрация</h2>
                    </div>
                    <div class="content_block">
                        <div class="reg_block">
                            <form method="POST" action="{{ route('register') }}" id="reg_form">
                                @csrf

                                <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')"
                                              required autofocus autocomplete="name" placeholder="ФИО *" />
                                <x-input-error :messages="$errors->get('name')" class="mt-2" />

                                <x-text-input id="phone" class="block mt-1 w-full" type="text" name="phone" :value="old('phone')"
                                              autocomplete="phone" placeholder="Телефон *" required />
                                <x-input-error :messages="$errors->get('phone')" class="mt-2" />

                                <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')"
                                              required autocomplete="username" placeholder="Email *" />
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />

                                <x-text-input id="city" class="block mt-1 w-full" type="text" name="city" :value="old('city')"
                                              autocomplete="city" placeholder="Город *" required />
                                <x-input-error :messages="$errors->get('city')" class="mt-2" />

                                <x-text-input id="password" class="block mt-1 w-full"
                                              type="password"
                                              name="password"
                                              placeholder="Введите пароль *"
                                              required autocomplete="new-password" />

                                <x-input-error :messages="$errors->get('password')" class="mt-2" />

                                <x-text-input id="password_confirmation" class="block mt-1 w-full"
                                              type="password"
                                              placeholder="Подтвердите пароль *"
                                              name="password_confirmation" required autocomplete="new-password" />

                                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />

                                <button type="submit">Зарегистрироваться</button>
                                <div class="check_pd">
                                    <input type="checkbox" checked="checked" required >
                                    <span>Даю своё согласие на
                                        <a href="/pages/obrabotka-personalnyh-dannyh">обработку персональных данных</a> в соответствии с Федеральным Законом №152-ФЗ от 27.07.2006 "О персональных данных"</span>
                                </div>
                            </form>
                        </div>
                        <div class="link_reg">Если у вас есть доступ к личному кабинету вы можете <a href="{{ route('login') }}">авторизоваться</a></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
