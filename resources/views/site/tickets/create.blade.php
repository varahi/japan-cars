@extends('layouts.app')

@section('content')

    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="container-fluid">
                    <div class="title_block"><h2>Создать новый тикет</h2></div>
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{ route('user.tickets.store') }}" method="POST">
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
                                <option value="{{ config('ticket.priority.low') }}">Низкий</option>
                                <option value="{{ config('ticket.priority.middle') }}">Средний</option>
                                <option value="{{ config('ticket.priority.high') }}">Высокий</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Создать тикет</button><br />
                        <a href="{{ route('user.tickets.index') }}" class="btn btn-secondary">Назад</a>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
