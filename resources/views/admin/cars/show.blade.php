@extends('admin.index')

@section('title', __('locallang.show') .' '.__('locallang.car'))

@section('content_header')
    <h1>{{ $car->title }}</h1>
@stop

@section('content')
    <p><strong>{{ __('locallang.brand') }}:</strong> {{ $car->brand }}</p>
    <p><strong>{{ __('locallang.model') }}:</strong> {{ $car->model }}</p>

    @if(isset($car->vin_number))
        <p><strong>{{ __('locallang.vin_number') }}:</strong> {{ $car->vin_number }}</p>
    @endif

    @if(isset($car->description))
        <p><strong>{{ __('locallang.description') }}:</strong><br> {!! $car->description !!}</p>
    @endif

    @if(isset($car->purchase_date))
        <p><strong>{{ __('locallang.purchase_date') }}:</strong> {{ $car->purchase_date->format(config('app.date_format')) }}</p>
    @endif

    @if(isset($car->loading_date))
        <p><strong>{{ __('locallang.loading_date') }}:</strong> {{ $car->loading_date->format(config('app.date_format')) }}</p>
    @endif

    @if(isset($car->unloading_date))
        <p><strong>{{ __('locallang.unloading_date') }}:</strong> {{ $car->unloading_date->format(config('app.date_format')) }}</p>
    @endif

    @if ($car->auction)
        <p><strong>{{ __('locallang.auction') }}:</strong> {{ $car->auction }}</p>
    @endif

    @if ($car->broker)
        <p><strong>{{ __('locallang.broker') }}:</strong> {{ $car->broker }}</p>
    @endif

    @if ($car->price)
        <p><strong>{{ __('locallang.price') }}:</strong> {{ number_format($car->price, 0, '.', ' ') }} </p>
    @endif

    @if ($car->price)
        <p><strong>{{ __('locallang.currency') }}:</strong> {{ $car->price_currency }}</p>
    @endif

    @if ($car->transport_type)
        <p><strong>{{ __('locallang.transport_type') }}:</strong> {{ $car->transport_type }}</p>
    @endif

    @if ($car->ship)
        <p><strong>{{ __('locallang.ship') }}:</strong> {{ $car->ship }}</p>
    @endif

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
