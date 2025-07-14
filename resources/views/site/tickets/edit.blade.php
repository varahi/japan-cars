@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="title_block">
                    <h2>Претензия - {{  $ticket->id }}</h2>
                </div>
                <div class="content_block">
                    <div class="claim_detail">
                        <div class="topic_question">
                            <div class="info">
                                <div class="date">
                                    <span>Дата:</span> <p>{{ $ticket->created_at->format(config('app.datetime_format')) }}</p>
                                </div>
                                <div class="author">
                                    <span>Автор:</span> <p>{{ $ticket->user->name }} {{ $ticket->user->email }}</p>
                                </div>
                            </div>
                            <div class="topic_name">
                                <h4>Тема претензии:</h4>
                                <p>{{ $ticket->title }}</p>
                            </div>
                            <div class="topic_desc">
                                <h4>Описание претензии: </h4>
                                <p>{{ $ticket->description }}</p>
                            </div>
                        </div>

                        @if($ticket->answers->count() === 0)
                            <div class="topic_answer">
                                <p>Пока нет ответа</p>
                            </div>
                        @else
                            @foreach($ticket->answers as $response)
                                <div class="topic_answer">
                                    <span>{{ $response->user->name }} - {{ $response->created_at->format(config('app.datetime_format')) }}</span>
                                    <p>{{ $response->answer }}</p>
                                </div>
                            @endforeach
                        @endif

                        <div class="add_claim">
                            <p>В этом текстовом поле вы можете написать текст ответа </p>
                            <form action="{{ route('user.tickets.responses.store', $ticket) }}" method="POST">
                                @csrf
                                <textarea name="answer" id="content" placeholder="Напишите текст ответа" required></textarea>
                                <div class="btn_claim">
                                    <div class="claim_list">
                                        <a href="{{ route('user.tickets.index') }}">Список претензий</a>
                                    </div>
                                    <div class="add_answer">
                                        <button>Отправить ответ</button>
                                    </div>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
