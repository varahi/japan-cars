@extends('admin.index')

@section('title', __('locallang.edit') .' '.__('locallang.review'))

@section('content_header')
    <h1>{{ __('locallang.edit') }} {{ __('locallang.review') }}</h1>
@stop

@section('content')
    <form action="{{ route('admin.reviews.update', $review) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="content">
            <div class="container-fluid">
                @include('admin.reviews.partials.fields')
            </div>
        </div>

        <div class="button-block">
            <button type="submit" class="btn btn-primary">{{ __('locallang.update') }}</button>
            <a href="{{ route('admin.reviews.index') }}" class="btn btn-secondary">{{ __('locallang.cancel') }}</a>
        </div>
    </form>
@stop
