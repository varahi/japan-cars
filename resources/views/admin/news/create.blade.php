@extends('admin.index')

@section('title', __('locallang.create') .' '.__('locallang.news'))

@section('content_header')
    <h1>{{ __('locallang.create') }} {{ __('locallang.news') }}/{{ __('locallang.article') }}</h1>
@stop

@section('content')
    <form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        @if ($errors->has('slug'))
            <div class="alert alert-danger">
                {{ $errors->first('slug') }}
            </div>
        @endif

        <div class="content">
            <div class="container-fluid">
                <!-- Tabs navigation -->
                @include('admin.news.partials.tabs')

                <!-- Tab Contents -->
                @include('admin.news.partials.tabs_content', ['model' => $news])
            </div>
        </div>
        <button type="submit" class="btn btn-primary">{{ __('locallang.create') }}</button>
        <a href="{{ route('admin.news.index') }}" class="btn btn-secondary">{{ __('locallang.cancel') }}</a>
    </form>
@stop
