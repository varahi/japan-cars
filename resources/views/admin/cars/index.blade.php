@extends('admin.index')

@section('title', __('locallang.cars'))

@section('content_header')
    <h1>{{ __('locallang.cars')  }}</h1><br />
    <a href="{{ route('admin.cars.create') }}" class="btn btn-success mb-3">{{ __('locallang.add_new_car')  }}</a>
@stop

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-hover">
        <tr>
            <th>{{ __('locallang.id')  }}</th>
            <th>{{ __('locallang.brand')  }}</th>
            <th>{{ __('locallang.model')  }}</th>
            <th>{{ __('locallang.vin_number')  }}</th>
            <th>{{ __('locallang.price')  }}</th>
            <th>{{ __('locallang.image')  }}</th>
{{--            <th>{{ __('locallang.is_hidden')  }}</th>--}}
{{--            <th>{{ __('locallang.position')  }}</th>--}}
            <th>{{ __('locallang.actions')  }}</th>
        </tr>
        @foreach($cars as $car)
            <tr @if($car->is_hidden) style="background-color: #dadada;" @endif>
                <td>{{ $car->id }}</td>
                <td>{{ $car->brand }}</td>
                <td>{{ $car->model }}</td>
                <td>{{ $car->vin_number }}</td>
                <td>{{ $car->price }}</td>
                <td>
                    @if(isset($car->image))
                        @if ($car->image)
                            <img src="{{ asset('/storage/' . $car->image) }}" alt="{{ $car->brand }}" class="img-thumbnail" style="max-height: 100px;">
                        @endif
                    @endif
                </td>
{{--                <td>{{ $car->is_hidden }}</td>--}}
{{--                <td>{{ $car->position }}</td>--}}
                <td>
                    <a href="{{ route('admin.cars.show', $car) }}" class="btn btn-info btn-sm">{{ __('locallang.show')  }}</a>
                    <a href="{{ route('admin.cars.edit', $car) }}" class="btn btn-primary btn-sm">{{ __('locallang.edit')  }}</a>
                    <form action="{{ route('admin.cars.destroy', $car) }}" method="POST" style="display:inline-block"
                          onsubmit="confirmDelete(this);">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">{{ __('locallang.delete') }}</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
@endsection
