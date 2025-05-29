@extends('adminlte::page')

@section('title', 'Просмотр новости')

@section('content_header')
    <h1>{{ $news->title }}</h1>
@stop

@section('content')
    <p><strong>Дата:</strong> {{ $news->datetime->format('d.m.Y H:i') }}</p>
    <p><strong>Автор:</strong> {{ $news->author }} ({{ $news->author_email }})</p>
    <p><strong>Тизер:</strong> {{ $news->teaser }}</p>
    <p><strong>Основной текст:</strong><br>{!! nl2br(e($news->bodytext)) !!}</p>

    <p><strong>Категории:</strong>
        @foreach($news->categories as $cat)
            <span class="badge badge-secondary">{{ $cat->title }}</span>
        @endforeach
    </p>

    <p>
        <a href="{{ route('admin.news.edit', $news) }}" class="btn btn-primary">Редактировать</a>
        <a href="{{ route('admin.news.index') }}" class="btn btn-secondary">Назад к списку</a>
    </p>
@stop
