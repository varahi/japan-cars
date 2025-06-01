@extends('admin.index')

@section('title', __('locallang.show') .' '.__('locallang.car'))

@section('content_header')
    <h1>{{ $car->title }}</h1>
@stop

@section('content')
    <p><strong>{{ __('locallang.brand') }}:</strong> {{ $car->brand }}</p>
    <p><strong>{{ __('locallang.description') }}:</strong><br> {!! $car->description !!}</p>

    @if(isset($car->image))
        @if ($car->image)
            <img src="{{ asset('/storage/' . $car->image) }}" alt="{{ $car->brand }}" class="img-thumbnail" style="max-width: 640px;">
        @endif
    @endif

    <div class="button-block">
        <p>
            <a href="{{ route('admin.cars.edit', $car) }}" class="btn btn-primary">{{ __('locallang.edit') }}</a>
            <a href="{{ route('admin.cars.index') }}" class="btn btn-secondary">{{ __('locallang.back_to_list') }}</a>
        </p>
    </div>

@stop
