@extends('admin.index')

@section('title', __('locallang.create') .' '.__('locallang.city'))

@section('content_header')
    <h1>{{ __('locallang.create') }} {{ __('locallang.city') }}</h1>
@stop

@section('content')
    <form action="{{ route('admin.cities.store') }}" method="POST">
        @csrf

        @if ($errors->has('slug'))
            <div class="alert alert-danger">
                {{ $errors->first('slug') }}
            </div>
        @endif

        <div class="content">
            <div class="container-fluid">
                @include('admin.cities.partials.fields')
            </div>
        </div>
        <button type="submit" class="btn btn-primary">{{ __('locallang.create') }}</button>
        <a href="{{ route('admin.cities.index') }}" class="btn btn-secondary">{{ __('locallang.cancel') }}</a>
    </form>
@stop
