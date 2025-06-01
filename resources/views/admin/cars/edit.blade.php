@extends('admin.index')

@section('title', __('locallang.edit') .' '. __('locallang.car'))

@section('content_header')
    <h1>{{ __('locallang.edit') }} {{ __('locallang.car') }}</h1>
@stop

@section('content')
    <form action="{{ route('admin.cars.update', $car) }}" method="POST">
        @csrf
        @method('PUT')

        @include('admin.cars.partials.fields')

        <button type="submit" class="btn btn-primary">{{ __('locallang.update') }}</button>
        <a href="{{ route('admin.cars.index') }}" class="btn btn-secondary">{{ __('locallang.cancel') }}</a>
    </form>
@endsection
