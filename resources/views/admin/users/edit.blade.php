@extends('admin.index')

@section('title', 'Редактировать пользователя')

@section('content_header')
    <h1>Редактировать пользователя</h1>
@stop

@section('content')
    <form action="{{ route('admin.users.update', $user) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name">Имя</label>
            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="form-control">
            @error('name') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="email">Email (не редактируем)</label>
            <input type="email" id="email" value="{{ $user->email }}" class="form-control" readonly>
        </div>

        <div class="form-group">
            <label for="avatar">Аватар</label>
            <input type="file" name="avatar" class="form-control">
        </div>

        @if ($user->avatar)
            <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="img-thumbnail" style="width: 100px; height: 100px;">
        @endif

        <button type="submit" class="btn btn-success">Сохранить</button>
        <a href="{{ route('admin.users.index') }}" class="btn btn-default">Отмена</a>
    </form>
@stop
