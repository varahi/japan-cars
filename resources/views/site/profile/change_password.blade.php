@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">

                @if (session('status'))
                    <div class="alert alert-success">
                        {{ session('status') }}
                    </div>
                @endif

                <div class="title_block">
                    <h2>{{ __('profile.change_password') }}</h2>
                </div>

                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="reg_block" style="width: 600px;">
                                <form method="post" action="{{ route('profile.update_password') }}" enctype="multipart/form-data">
                                @csrf
                                @method('put')
                                    <input type="password" id="password" name="password" placeholder="Новый пароль">
                                    @error('password') <!-- Проверяем ошибку для конкретного поля -->
                                    <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror

                                    <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Подтвердите новый пароль">
                                    @error('password_confirmation') <!-- Проверяем ошибку для конкретного поля -->
                                    <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror

                                    <button>{{ __('profile.change_password') }}</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
