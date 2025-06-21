@extends('layouts.app')

@section('content')

    <div class="container">
        <div class="row">
            <div class="col-md-12">

                <h1>Список тикетов</h1>
{{--                @if(session('success'))--}}
{{--                    <div class="alert alert-success">{{ session('success') }}</div>--}}
{{--                @endif--}}

                <a href="{{ route('user.tickets.create') }}" class="btn btn-primary">Создать новый тикет</a>

                <table>
                    <thead>
                    <tr>
                        <th>Название</th>
                        <th>Описание</th>
                        <th>Приоритет</th>
                        <th>Статус</th>
{{--                        <th>Действия</th>--}}
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($tickets as $ticket)
                        <tr>
                            <td>{{ $ticket->title }}</td>
                            <td>{{ $ticket->description }}</td>
                            <td>{{ $ticket->priority }}</td>
                            <td>{{ $ticket->status }}</td>
{{--                            <td>--}}
{{--                                <a href="{{ route('user.tickets.edit', $ticket->id) }}">Редактировать</a>--}}
{{--                                <form action="{{ route('user.tickets.destroy', $ticket->id) }}" method="POST" style="display:inline;">--}}
{{--                                    @csrf--}}
{{--                                    @method('DELETE')--}}
{{--                                    <button type="submit">Удалить</button>--}}
{{--                                </form>--}}
{{--                            </td>--}}
                        </tr>
                    @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>

@endsection
