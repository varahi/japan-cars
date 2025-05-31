@extends('admin.index')

@section('title', 'Редактировать новость')

@section('content_header')
    <h1>{{ __('locallang.edit') }} {{ __('locallang.news') }}</h1>
@stop

@section('content')
    <form action="{{ route('admin.news.update', $news) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @include('admin.news.partials.fields')

        <button type="submit" class="btn btn-primary">{{ __('locallang.update') }}</button>
        <a href="{{ route('admin.news.index') }}" class="btn btn-secondary">{{ __('locallang.cancel') }}</a>
    </form>
@stop
