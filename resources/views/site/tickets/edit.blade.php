@extends('layouts.app')

@section('content')

    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="container-fluid">
                    <div class="title_block"><h2>Заявка #{{ $ticket->id }}</h2></div>

                    <p><strong>{{ __('locallang.date') }}:</strong> {{ $ticket->created_at }}</p>
                    <p><strong>{{ __('locallang.author') }}:</strong> {{ $ticket->user->name }} {{ $ticket->user->email }}</p>
                    <p><strong>{{ __('locallang.title') }}:</strong> {{ $ticket->title }}</p>
                    <p><strong>{{ __('locallang.question') }}:</strong> <span style="white-space: pre-wrap;">{{ $ticket->description }}</span></p>

                    <h3>{{ __('locallang.answers') }}</h3>

                    <div class="responses my-4">
                        @foreach($ticket->answers as $response)
                            <div class="response mb-3 p-3 border rounded bg-light">
                                <p class="mb-1"><strong>{{ $response->user->name }}:</strong></p>
                                <p class="mb-1" style="white-space: pre-wrap;">{{ $response->answer }}</p>
                                <p class="mb-0 text-muted"><small>{{ $response->created_at->format('d.m.Y H:i') }}</small></p>
                            </div>
                        @endforeach
                    </div>

                    <form action="{{ route('user.tickets.responses.store', $ticket) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="answer">{{ __('locallang.reply') }}</label>
                            <textarea name="answer" id="content" class="form-control" rows="5" required></textarea>
                        </div>

                        <div class="button-block">
                            <button type="submit" class="btn btn-primary">{{ __('locallang.submit') }}</button>
                        </div>
                    </form>
                    <a href="{{ route('user.tickets.index') }}" class="btn btn-secondary">{{ __('locallang.ticket_list') }}</a>

                </div>
            </div>
        </div>
    </div>

@endsection
