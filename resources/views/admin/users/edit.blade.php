@extends('admin.index')

@section('title', __('locallang.edit_user'))

@section('content_header')
    <h1>{{ __('locallang.edit_user') }}</h1>
@stop

@section('content')
    <form action="{{ route('admin.users.update', $user) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name">{{ __('locallang.name') }}</label>
            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="form-control">
            @error('name') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="email">{{ __('locallang.email') }} (не редактируем)</label>
            <input type="email" id="email" value="{{ $user->email }}" class="form-control" readonly>
        </div>

        <div class="form-group">
            <label for="roles">{{ __('locallang.roles') }}</label>
            <select name="roles[]" id="roles" class="form-control" multiple>
                @foreach($roles as $role)
                    <option value="{{ $role->name }}" {{ $user->hasRole($role->name) ? 'selected' : '' }}>
                        {{ $role->name }}
                    </option>
                @endforeach
            </select>
            @error('roles') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="avatar">{{ __('locallang.avatar') }}</label>
            <input type="file" name="avatar" class="form-control">
        </div>

        @if ($user->avatar)
            <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="img-thumbnail" style="max-width: 260px;"><br /><br />
        @endif

        <button type="submit" class="btn btn-success">{{ __('locallang.save') }}</button>
        <a href="{{ route('admin.users.index') }}" class="btn btn-default">{{ __('locallang.cancel') }}</a>
    </form>
@stop
