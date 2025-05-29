@extends('adminlte::page')

@section('title', 'Редактировать новость')

@section('content_header')
    <h1>Редактировать новость</h1>
@stop

@section('content')
    <form action="{{ route('admin.news.update', $news) }}" method="POST">
        @csrf
        @method('PUT')

        @include('admin.news.partials.fields')

        <button type="submit" class="btn btn-primary">Обновить</button>
        <a href="{{ route('admin.news.index') }}" class="btn btn-secondary">Отмена</a>
    </form>
@stop
