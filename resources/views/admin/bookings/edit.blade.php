@extends('admin.index')

@section('title', __('locallang.edit') .' '. __('locallang.booking'))

@section('content_header')
    <h1>{{ __('locallang.edit') }} {{ __('locallang.booking') }}</h1>
@stop

@section('content')
    <form action="{{ route('admin.bookings.update', $booking) }}" method="POST" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="content">
            <div class="container-fluid">

                <!-- Tabs navigation -->
                @include('admin.bookings.partials.tabs')

                <!-- Tab Contents -->
                @include('admin.bookings.partials.tabs_content', ['model' => $booking])
            </div>
        </div>

        <div class="button-block">
            <button type="submit" class="btn btn-primary">{{ __('locallang.update') }}</button>
            <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary">{{ __('locallang.cancel') }}</a>
        </div>
    </form>

@endsection
