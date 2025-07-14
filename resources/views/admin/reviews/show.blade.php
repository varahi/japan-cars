@extends('admin.index')

@section('title', __('locallang.show') .' '.$review->author)

@section('content_header')
    <h1>{{ $review->author }}</h1>
@stop

@section('content')
    <p><strong>{{ __('locallang.date') }}:</strong> {{ $review->date->format(config('app.datetime_format')) }}</p>
    <p><strong>{{ __('locallang.author') }}:</strong> {{ $review->author }}</p>
    <p><strong>{{ __('locallang.description') }}:</strong><br> {!! $review->description !!}</p>
    @if(isset($review->image))
        <p><strong>{{ __('locallang.image') }}:</strong><br></p>
        @if ($review->image)
            <img src="{{ asset('/storage/' . $review->image) }}" alt="{{ $review->car }}" class="img-thumbnail" style="max-width: 640px;">
        @endif
    @endif


    <div class="button-block">
        <p>
            <a href="{{ route('admin.reviews.edit', $review) }}" class="btn btn-primary">{{ __('locallang.edit') }}</a>
            <a href="{{ route('admin.reviews.index') }}" class="btn btn-secondary">{{ __('locallang.back_to_list') }}</a>
        </p>
    </div>
@stop
