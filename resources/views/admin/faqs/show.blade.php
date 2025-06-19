@extends('admin.index')

@section('title', __('locallang.show') .' '.$faq->question)

@section('content_header')
    <h1>{{ $faq->question }}</h1>
@stop

@section('content')
    <p><strong>{{ __('locallang.question') }}:</strong> {{ $faq->question }}</p>
    <p><strong>{{ __('locallang.answer') }}:</strong> {!! $faq->answer !!}</p>
    <div class="button-block">
        <p>
            <a href="{{ route('admin.faqs.edit', $faq) }}" class="btn btn-primary">{{ __('locallang.edit') }}</a>
            <a href="{{ route('admin.faqs.index') }}" class="btn btn-secondary">{{ __('locallang.back_to_list') }}</a>
        </p>
    </div>
@stop
