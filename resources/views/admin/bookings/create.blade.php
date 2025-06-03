@extends('admin.index')

@section('title', __('locallang.create') .' '.__('locallang.booking'))

@section('content_header')
    <h1>{{ __('locallang.create') }} {{ __('locallang.car') }}</h1>
@stop

@section('content')
    <form action="{{ route('admin.bookings.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="content">
            <div class="container-fluid">
                <!-- Tabs navigation -->
{{--                @include('admin.news.partials.tabs')--}}

                <!-- Tab Contents -->
{{--                @include('admin.news.partials.tabs_content', ['model' => $news])--}}

                @include('admin.bookings.partials.fields')--}}
            </div>
        </div>

        <div class="button-block">
            <button type="submit" class="btn btn-primary">{{ __('locallang.create') }}</button>
            <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary">{{ __('locallang.cancel') }}</a>
        </div>
    </form>
@endsection
