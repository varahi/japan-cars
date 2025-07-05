@extends('admin.index')

@section('title', __('locallang.edit') .' '.__('locallang.city'))

@section('content_header')
    <h1>{{ __('locallang.edit') }} {{ __('locallang.city') }}</h1>
@stop

@section('content')
    <form action="{{ route('admin.cities.update', $city) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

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

        <div class="button-block">
            <button type="submit" class="btn btn-primary">{{ __('locallang.update') }}</button>
            <a href="{{ route('admin.cities.index') }}" class="btn btn-secondary">{{ __('locallang.cancel') }}</a>
        </div>
    </form>
@stop
