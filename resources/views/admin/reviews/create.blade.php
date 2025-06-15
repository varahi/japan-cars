@extends('admin.index')

@section('title', __('locallang.create') .' '.__('locallang.review'))

@section('content_header')
    <h1>{{ __('locallang.create') }} {{ __('locallang.review') }}</h1>
@stop

@section('content')
    <form action="{{ route('admin.reviews.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="content">
            <div class="container-fluid">
                @include('admin.reviews.partials.fields')
            </div>
        </div>
        <button type="submit" class="btn btn-primary">{{ __('locallang.create') }}</button>
        <a href="{{ route('admin.reviews.index') }}" class="btn btn-secondary">{{ __('locallang.cancel') }}</a>
    </form>
@stop
