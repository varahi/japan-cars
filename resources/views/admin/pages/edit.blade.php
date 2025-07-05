@extends('admin.index')

@section('title', __('locallang.edit') .' '.__('locallang.page'))

@section('content_header')
    <h1>{{ __('locallang.edit') }} {{ __('locallang.page') }}</h1>
@stop

@section('content')
    <form action="{{ route('admin.pages.update', $page) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @if ($errors->has('slug'))
            <div class="alert alert-danger">
                {{ $errors->first('slug') }}
            </div>
        @endif

        <div class="content">
            <div class="container-fluid">
                <!-- Tabs navigation -->
                @include('admin.pages.partials.tabs')

                <!-- Tab Contents -->
                @include('admin.pages.partials.tabs_content', ['model' => $page])
            </div>
        </div>

        <div class="button-block">
            <button type="submit" class="btn btn-primary">{{ __('locallang.update') }}</button>
            <a href="{{ route('admin.pages.index') }}" class="btn btn-secondary">{{ __('locallang.cancel') }}</a>
        </div>
    </form>
@stop
