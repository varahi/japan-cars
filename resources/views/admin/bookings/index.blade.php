@extends('admin.index')

@section('title', __('locallang.bookings'))

@section('content_header')
    <h1>{{ __('locallang.bookings')  }}</h1><br />
    <a href="{{ route('admin.bookings.create') }}" class="btn btn-success mb-3">{{ __('locallang.add_new_booking')  }}</a>
@stop

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-hover">
        <thead>
        <tr>
            <th>Date</th>
            <th>INN</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($bookings as $booking)
            <tr>
                <td>{{ $booking->date }}</td>
                <td>{{ $booking->inn }}</td>
                <td>
                    <a href="{{ route('admin.bookings.edit', $booking->id) }}" class="btn btn-warning">Edit</a>
                    <form action="{{ route('admin.bookings.destroy', $booking->id) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
