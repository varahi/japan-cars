@extends('admin.index')

@section('title', __('locallang.edit') .' '.__('locallang.stages_list'))

@section('content_header')
    <h1>{{ __('locallang.edit') }} {{ __('locallang.stages_list') }}</h1>
@stop

@section('content')
    <form action="{{ route('admin.stages-list.update', $stages_list) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="content">
            <div class="container-fluid">
                @include('admin.stages_list.partials.fields')
            </div>
        </div>

        <div class="button-block">
            <button type="submit" class="btn btn-primary">{{ __('locallang.update') }}</button>
            <a href="{{ route('admin.stages-list.index') }}" class="btn btn-secondary">{{ __('locallang.cancel') }}</a>
        </div>
    </form>
@stop
