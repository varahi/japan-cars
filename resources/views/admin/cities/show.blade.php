@extends('admin.index')

@section('title', __('locallang.show') .' '.$city->title)

@section('content_header')
    <h1>{{ $city->title }}</h1>
@stop

@section('content')
    <p><strong>{{ __('locallang.title') }}:</strong> {{ $city->title }}</p>

{{--    <p><strong>{{ __('locallang.image') }}:</strong><br></p>--}}
{{--    @if(isset($city->image))--}}
{{--        @if ($city->image)--}}
{{--            <img src="{{ $city->image_url }}" alt="{{ $city->name }}" class="img-thumbnail" style="max-width: 640px;">--}}
{{--        @endif--}}
{{--    @endif--}}

    <div class="button-block">
        <p>
            <a href="{{ route('admin.cities.edit', $city) }}" class="btn btn-primary">{{ __('locallang.edit') }}</a>
            <a href="{{ route('admin.cities.index') }}" class="btn btn-secondary">{{ __('locallang.back_to_list') }}</a>
        </p>
    </div>
@stop
