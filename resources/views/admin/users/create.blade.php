@extends('admin.index')

@section('title', __('locallang.create_user'))

@section('content_header')
    <h1>{{ __('locallang.create_user') }}</h1>
@stop

@section('content')
    <form method="POST" action="{{ route('admin.users.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label for="name">{{ __('locallang.name') }}</label>
            <input type="text" id="name" name="name" class="form-control" required value="{{ old('name') }}">
        </div>

        <div class="form-group">
            <label for="email">{{ __('locallang.email') }}</label>
            <input type="email" id="email" name="email" class="form-control" required value="{{ old('email') }}">
        </div>

        <div class="form-group">
            <label for="password">{{ __('locallang.password') }}</label>
            <input type="password" id="password" name="password" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="password_confirmation">{{ __('locallang.confirm_password') }}</label>
            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="avatar">{{ __('locallang.avatar') }}</label>
            <input type="file" name="avatar" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">{{ __('locallang.create_user') }}</button>
    </form>
@stop
