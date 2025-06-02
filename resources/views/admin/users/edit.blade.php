@extends('admin.index')

@section('title', __('locallang.edit_user'))

@section('content_header')
    <h1>{{ __('locallang.edit_user') }}</h1>
@stop

@section('content')
    <form action="{{ route('admin.users.update', $user) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="content">
            <div class="container-fluid">
                @include('admin.users.partials.fields')
            </div>
        </div>

        <div class="button-block">
            <button type="submit" class="btn btn-success">{{ __('locallang.save') }}</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-default">{{ __('locallang.cancel') }}</a>
        </div>

    </form>
@stop
