@extends('admin.index')

@section('title', __('locallang.reviews'))

@section('content_header')
    <h1>{{ __('locallang.reviews')  }}</h1><br />
    <a href="{{ route('admin.reviews.create') }}" class="btn btn-success mb-3">{{ __('locallang.add_review')  }}</a>
@stop

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>ID</th>
            <th>{{ __('locallang.author')  }}</th>
            <th>{{ __('locallang.review')  }}</th>
            <th>{{ __('locallang.date')  }}</th>
            <th>{{ __('locallang.city')  }}</th>
            <th>{{ __('locallang.is_hidden')  }}</th>
            <th>{{ __('locallang.position')  }}</th>
            <th>{{ __('locallang.actions')  }}</th>
        </tr>
        </thead>
        <tbody>
        @foreach($reviews as $item)
            <tr @if($item->is_hidden) style="background-color: #dadada;" @endif>
                <td>{{ $item->id }}</td>
                <td>{{ $item->author }}</td>
                <td>{!! Str::limit($item->description, 50) !!}</td>
                <td>{{ $item->date->format(config('app.date_format')) }}</td>
                <td>{{ $item->city }}</td>
                <td>{{ $item->is_hidden }}</td>
                <td>{{ $item->position }}</td>
                <td>
                    <a href="{{ route('admin.reviews.show', $item) }}" class="btn btn-info btn-sm">{{ __('locallang.show')  }}</a>
                    <a href="{{ route('admin.reviews.edit', $item) }}" class="btn btn-primary btn-sm">{{ __('locallang.edit')  }}</a>
                    <form action="{{ route('admin.reviews.destroy', $item) }}" method="POST" style="display:inline-block"
                          onsubmit="confirmDelete(this);">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">{{ __('locallang.delete') }}</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
