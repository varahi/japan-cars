@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="title_block">
                    <h2>Претензии</h2>
                </div>
                <div class="content_block">
                    <div class="claim_add">
                        <a href="{{ route('user.tickets.create') }}">Создать претензию</a>
                    </div>
                    <div class="claims_items">
                        @if($tickets->count() > 0)
                            @foreach($tickets as $ticket)
                                <div class="item">
                                    <div class="name">
                                        {{ $ticket->title }}
                                        {{--{{ Str::limit($ticket->description, 150) }}--}}
                                    </div>
                                    <div class="status">
                                        @if ($ticket->status == config('ticket.status.open'))
                                            Идет беседа
                                        @elseif ($ticket->status == config('ticket.status.close'))
                                            Заыершено
                                        @endif
                                    </div>
                                    <div class="open">
                                        <a href="{{ route('user.tickets.edit', $ticket->id) }}">Открыть претензию</a>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <p>У вас нет октрытых заявок в службу поддержки</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
