@extends('admin.index')

@section('content')
    <h1>Редактировать автомобиль</h1>

    <form action="{{ route('admin.cars.update', $car) }}" method="POST">
        @csrf
        @method('PUT')
        <div>
            <label>Бренд</label>
            <input type="text" name="brand" value="{{ $car->brand }}" required>
        </div>
        <div>
            <label>Модель</label>
            <input type="text" name="model" value="{{ $car->model }}" required>
        </div>
        <!-- Добавьте другие поля -->
        <button type="submit">Обновить</button>
    </form>
@endsection
