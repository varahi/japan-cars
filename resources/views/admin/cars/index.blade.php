@extends('admin.index')

@section('content')
    <h1>Автомобили</h1>
    <a href="{{ route('admin.cars.create') }}">Добавить новый автомобиль</a>
    @if(session('success'))
        <div>{{ session('success') }}</div>
    @endif

    <table>
        <tr>
            <th>Бренд</th>
            <th>Модель</th>
            <th>Действия</th>
        </tr>
        @foreach($cars as $car)
            <tr>
                <td>{{ $car->brand }}</td>
                <td>{{ $car->model }}</td>
                <td>
                    <a href="{{ route('admin.cars.edit', $car) }}">Редактировать</a>
                    <form action="{{ route('admin.cars.destroy', $car) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Удалить</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
@endsection
