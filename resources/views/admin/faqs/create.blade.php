@extends('admin.index')

@section('title', __('locallang.create') .' '.__('locallang.question'))

@section('content_header')
    <h1>{{ __('locallang.create') }} {{ __('locallang.question') }}</h1>
@stop

@section('content')
    <form action="{{ route('admin.faqs.store') }}" method="POST">
        @csrf
        <div class="content">
            <div class="container-fluid">
                @include('admin.faqs.partials.fields')
            </div>
        </div>
        <button type="submit" class="btn btn-primary">{{ __('locallang.create') }}</button>
        <a href="{{ route('admin.faqs.index') }}" class="btn btn-secondary">{{ __('locallang.cancel') }}</a>
    </form>
@stop
