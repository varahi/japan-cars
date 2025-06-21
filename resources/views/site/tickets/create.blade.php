@extends('layouts.app')

@section('content')

    <div class="container">
        <div class="row">
            <div class="col-md-12">

                <h1>Создать новый тикет</h1>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.tickets.store') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="title">Заголовок</label>
                        <input type="text" id="title" name="title" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="description">Описание</label>
                        <textarea id="description" name="description" class="form-control" rows="5" required></textarea>
                    </div>

                    <div class="form-group">
                        <label for="priority">Приоритет</label>
                        <select id="priority" name="priority" class="form-control" required>
                            <option value="1">Низкий</option>
                            <option value="2">Средний</option>
                            <option value="3">Высокий</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">Создать тикет</button>
                    <a href="{{ route('admin.tickets.index') }}" class="btn btn-secondary">Назад</a>
                </form>

            </div>
        </div>
    </div>

@endsection
