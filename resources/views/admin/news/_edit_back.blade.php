@extends('admin.index')

@section('title', __('locallang.edit') .' '.__('locallang.news'))

@section('content_header')
    <h1>{{ __('locallang.edit') }} {{ __('locallang.news') }}</h1>
@stop

@section('content')
    <form action="{{ route('admin.news.update', $news) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @include('admin.news.partials.fields')
        @include('admin.news.partials.seo')
        @include('admin.news.partials.categories')

        <button type="submit" class="btn btn-primary">{{ __('locallang.update') }}</button>
        <a href="{{ route('admin.news.index') }}" class="btn btn-secondary">{{ __('locallang.cancel') }}</a>
    </form>
@stop
