@extends('layouts.app')

@section('content')
    <section id="content_page">
        <div class="container">
            <div class="row">
                <div class="col-md-12">

                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <div class="title_block">
                        <h2>{{ __('locallang.reset_password') }}</h2>
                    </div>
                    <div class="content_block">
                        <div class="auth">
                            <form method="POST" action="{{ route('password.email') }}">
                                @csrf

                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" placeholder="Введите ваш E-mail"
                                       name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                                @error('email')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror

                                <button type="submit">Восстановить пароль</button>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
