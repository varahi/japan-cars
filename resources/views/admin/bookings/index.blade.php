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
            <th>User</th>
            <th>Date</th>
            <th>Car</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($bookings as $booking)
            <tr>
                <td>{{ $booking->user->name }}</td>
                <td>{{ $booking->date->format(config('app.date_format'))  }}</td>
                <td>
                    @foreach ($booking->cars as $car)
                        <p>ID: {{ $car->id }}, Название: {{ $car->brand }} {{ $car->model }}</p>
                    @endforeach
                </td>
                <td>
{{--                    <a href="{{ route('admin.bookings.show', $booking) }}" class="btn btn-info btn-sm">{{ __('locallang.show')  }}</a>--}}
                    <a href="{{ route('admin.bookings.edit', $booking) }}" class="btn btn-primary btn-sm">{{ __('locallang.edit')  }}</a>
                    <form action="{{ route('admin.bookings.destroy', $booking) }}" method="POST" style="display:inline-block"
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
