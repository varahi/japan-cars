@extends('admin.index')

@section('title', __('locallang.categories'))

@section('content_header')
    <h1>{{ __('locallang.categories')  }}</h1><br />
    <a href="{{ route('admin.categories.create') }}" class="btn btn-success mb-3">{{ __('locallang.add_category')  }}</a>
@stop

@section('content')

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>ID</th>
            <th>{{ __('locallang.title')  }}</th>
            <th>{{ __('locallang.parent')  }}</th>
            <th>{{ __('locallang.actions')  }}</th>
        </tr>
        </thead>
        <tbody>
        @foreach($categories as $category)
            @include('admin.categories.partials.row', ['category' => $category, 'level' => 0])
        @endforeach
        </tbody>
    </table>
@endsection
