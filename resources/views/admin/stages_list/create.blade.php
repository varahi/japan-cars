@extends('admin.index')

@section('title', __('locallang.create') .' '.__('locallang.stages_list'))

@section('content_header')
    <h1>{{ __('locallang.create') }} {{ __('locallang.stages_list') }}</h1>
@stop

@section('content')
    <form action="{{ route('admin.stages-list.store') }}" method="POST">
        @csrf

        <div class="content">
            <div class="container-fluid">
                @include('admin.stages_list.partials.fields')
            </div>
        </div>
        <button type="submit" class="btn btn-primary">{{ __('locallang.create') }}</button>
        <a href="{{ route('admin.stages-list.index') }}" class="btn btn-secondary">{{ __('locallang.cancel') }}</a>
    </form>
@stop
