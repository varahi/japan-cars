@extends('admin.index')

@section('title', __('locallang.show') .' '.$news->title)

@section('content_header')
    <h1>{{ $news->title }}</h1>
@stop

@section('content')
    <p><strong>{{ __('locallang.date') }}:</strong> {{ $news->datetime->format(config('app.datetime_format')) }}</p>
    <p><strong>{{ __('locallang.author') }}:</strong> {{ $news->author }} ({{ $news->author_email }})</p>
    <p><strong>{{ __('locallang.teaser') }}:</strong> {{ $news->teaser }}</p>
{{--    <p><strong>Основной текст:</strong><br>{!! nl2br(e($news->bodytext)) !!}</p>--}}
    <p><strong>{{ __('locallang.bodytext') }}:</strong><br> {!! $news->bodytext !!}</p>
    <p><strong>{{ __('locallang.categories') }}:</strong>
        @foreach($news->categories as $cat)
            <span class="badge badge-secondary">{{ $cat->title }}</span>
        @endforeach
    </p>

    <p><strong>{{ __('locallang.image') }}:</strong><br></p>
    @if(isset($news->image))
        @if ($news->image)
            <img src="{{ $news->image_url }}" alt="{{ $news->name }}" class="img-thumbnail" style="max-width: 640px;">
        @endif
    @endif

    <div class="button-block">
        <p>
            <a href="{{ route('admin.news.edit', $news) }}" class="btn btn-primary">{{ __('locallang.edit') }}</a>
            <a href="{{ route('admin.news.index') }}" class="btn btn-secondary">{{ __('locallang.back_to_list') }}</a>
        </p>
    </div>
@stop
