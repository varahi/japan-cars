@extends('admin.index')

@section('content')
    <h1>Добавить новый автомобиль</h1>

    <form action="{{ route('admin.cars.store') }}" method="POST">
        @csrf
        <div>
            <label>Бренд</label>
            <input type="text" name="brand" required>
        </div>
        <div>
            <label>Модель</label>
            <input type="text" name="model" required>
        </div>

        <div>
            <label>Slug</label>
            <input type="text" name="slug" required>
        </div>

        <!-- Добавьте другие поля -->
        <button type="submit">Создать</button>
    </form>
@endsection
