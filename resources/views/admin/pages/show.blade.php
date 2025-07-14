@extends('admin.index')

@section('title', __('locallang.show') .' '.$page->title)

@section('content_header')
    <h1>{{ $page->title }}</h1>
@stop

@section('content')
    <p><strong>{{ __('locallang.date') }}:</strong> {{ $page->datetime->format(config('app.datetime_format')) }}</p>
    <p><strong>{{ __('locallang.author') }}:</strong> {{ $page->author }} ({{ $page->author_email }})</p>
    <p><strong>{{ __('locallang.teaser') }}:</strong> {{ $page->teaser }}</p>
    <p><strong>{{ __('locallang.bodytext') }}:</strong><br> {!! $page->bodytext !!}</p>

    <p><strong>{{ __('locallang.image') }}:</strong><br></p>
    @if(isset($page->image))
        @if ($page->image)
            <img src="{{ $page->image_url }}" alt="{{ $page->name }}" class="img-thumbnail" style="max-width: 640px;">
        @endif
    @endif

    <div class="button-block">
        <p>
            <a href="{{ route('admin.pages.edit', $page) }}" class="btn btn-primary">{{ __('locallang.edit') }}</a>
            <a href="{{ route('admin.pages.index') }}" class="btn btn-secondary">{{ __('locallang.back_to_list') }}</a>
        </p>
    </div>
@stop
