@extends('admin.index')

@section('title', __('locallang.calculates'))

@section('content_header')
    <h1>{{ __('locallang.calculates')  }}</h1><br />
@stop

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>{{ __('locallang.id')  }}</th>
            <th>{{ __('locallang.name')  }}</th>
            <th>{{ __('locallang.email')  }}</th>
            <th>{{ __('locallang.city')  }}</th>
            <th>{{ __('locallang.brand')  }}</th>
            <th>{{ __('locallang.year')  }}</th>
            <th>{{ __('locallang.phone')  }}</th>
            <th>{{ __('locallang.date')  }}</th>
            <th>{{ __('locallang.actions')  }}</th>
        </tr>
        </thead>
        <tbody>
        @foreach($feedbacks as $item)
            <tr>
                <td>{{ $item->id }}</td>
                <td>{{ $item->name }}</td>
                <td>{{ $item->email }}</td>
                <td>{{ $item->city }}</td>
                <td>{{ $item->brand }}</td>
                <td>{{ $item->year }}</td>
                <td>{{ $item->phone }}</td>
                <td>{{ $item->created_at->format(config('app.datetime_format')) }}</td>
                <td>
                    <form action="{{ route('admin.feedbacks.destroy', $item) }}" method="POST" style="display:inline-block"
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
