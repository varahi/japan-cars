@extends('layouts.app')

@section('content')
    <section id="content_page">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="title_block">
                        <h2>Авторизация</h2>
                    </div>
                    <div class="content_block">
                        <div class="auth">
                            <form method="POST" action="{{ route('login') }}" id="auth_form">
                                @csrf

                                <!-- Email Address -->
                                <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="Email" />
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />

                                <!-- Password -->
                                <x-text-input id="password" class="block mt-1 w-full"
                                              type="password"
                                              name="password"
                                              placeholder="Пароль"
                                              required autocomplete="current-password" />
                                <x-input-error :messages="$errors->get('password')" class="mt-2" />

                                <button type="submit">Войти в личный кабинет</button>

                                <!-- Remember Me -->
{{--                                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">--}}
{{--                                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>--}}

                                <div class="flex items-center justify-end mt-4" style="margin-top: 15px;">
                                    @if (Route::has('password.request'))
                                        <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                                            {{ __('passwords.forgot') }}
                                        </a>
                                    @endif

                                </div>
                            </form>
                        </div>
                        <div class="link_reg">Если у вас нет доступа к личному кабинету вы можете
                            <a href="{{ route('register') }}">зарегистрироваться</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
