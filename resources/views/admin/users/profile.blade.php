@extends('admin.index')

@section('title', __('locallang.edit_profile'))

@section('content_header')
    <h1>{{ __('locallang.edit_profile') }} - {{ $user->name  }}</h1>
@stop

@section('content')

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label for="name">{{ __('locallang.name') }}</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}" required>
        </div>

        <div class="form-group">
            <label for="email">{{ __('locallang.email') }}</label>
            <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $user->email) }}" required readonly>
        </div>

        <div class="form-group">
            <label for="password">{{ __('locallang.new_password') }}</label>
            <input type="password" class="form-control" id="password" name="password">
            <small class="form-text text-muted">{{ __('locallang.leave_blank') }}</small>
        </div>

        <div class="form-group">
            <label for="password_confirmation">{{ __('locallang.confirm_new_password') }}</label>
            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
        </div>

        <div class="form-group">
            <label for="avatar">{{ __('locallang.avatar') }}</label>
            <input type="file" name="avatar" class="form-control">
        </div>

        @if ($user->avatar)
            <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="img-thumbnail" style="max-width: 260px;">
            <div class="form-group">
                <label for="delete_avatar">{{ __('locallang.delete_image') }}</label><br />
                <input type="checkbox" name="delete_avatar" id="delete_avatar" value="1">
            </div>
        @endif

        <button type="submit" class="btn btn-primary">{{ __('locallang.update_profile') }}</button>
    </form>

@endsection
