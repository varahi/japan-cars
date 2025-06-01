@extends('admin.index')

@section('title', 'Добавить новость')

@section('content_header')
    <h1>Добавить новость</h1>
@stop

@section('content')
    <form action="{{ route('admin.news.store') }}" method="POST">
        @csrf

        @include('admin.news.partials.fields', ['news' => null])

        <button type="submit" class="btn btn-primary">{{ __('locallang.create') }}</button>
        <a href="{{ route('admin.news.index') }}" class="btn btn-secondary">{{ __('locallang.cancel') }}</a>
    </form>
@stop
