@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="container-fluid">
                    <div class="title_block">
                        <h2>Список тикетов</h2>
                    </div>
                    <a href="{{ route('user.tickets.create') }}" class="btn btn-primary">Создать новый тикет</a><br /><br />
                    <table class="table table-bordered _table-hover">
                        <thead>
                        <tr>
                            <th>Название</th>
                            <th>Описание</th>
                            <th>Приоритет</th>
                            <th>Статус</th>
                            <th>Действия</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($tickets as $ticket)
                            <tr>
                                <td>{{ $ticket->title }}</td>
                                <td>{{ Str::limit($ticket->description, 150) }}</td>
                                <td>
                                    @if ($ticket->priority == config('ticket.priority.low'))
                                        Низкий
                                    @elseif ($ticket->priority == config('ticket.priority.middle'))
                                        Средний
                                    @elseif ($ticket->priority == config('ticket.priority.high'))
                                        Высокий
                                    @endif
                                </td>
                                <td>
                                    @if ($ticket->status == config('ticket.status.open'))
                                        Открыт
                                    @elseif ($ticket->status == config('ticket.status.close'))
                                        Закрыт
                                    @endif
                                </td>
                                <td><a href="{{ route('user.tickets.show', $ticket->id) }}" class="btn btn-primary">Показать</a></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
