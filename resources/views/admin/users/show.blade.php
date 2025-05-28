@extends('adminlte::page')

@section('title', 'Пользователь')

@section('content_header')
    <h1>Пользователь {{ $user->name }}</h1>
@stop

@section('content')
    <p><strong>ID:</strong> {{ $user->id }}</p>
    <p><strong>Имя:</strong> {{ $user->name }}</p>
    <p><strong>Email:</strong> {{ $user->email }}</p>

    <a href="{{ route('admin.users.index') }}" class="btn btn-default">Назад к списку</a>
    <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-primary">Редактировать</a>
@stop
