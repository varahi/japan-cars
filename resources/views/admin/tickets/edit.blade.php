@extends('admin.index')

@section('title', __('locallang.edit') .' '.__('locallang.question'))

@section('content_header')
    <h1>{{ __('locallang.process_task') }} #{{ $ticket->id }}</h1>
@stop

@section('content')

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="content">
        <div class="container-fluid">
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
                        <p class="mb-0 text-muted"><small>{{ $response->created_at->format(config('app.datetime_format')) }}</small></p>
                    </div>
                @endforeach
            </div>
            <form action="{{ route('admin.tickets.responses.store', $ticket) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="answer">{{ __('locallang.reply') }}</label>
                    <textarea name="answer" id="content" class="form-control" rows="5" required></textarea>
                </div>

                <div class="form-group form-check">
                    @if($ticket->status == '1')
                        <!-- Тикет закрыт, можно его открыть -->
                        <input type="checkbox" name="open_ticket" id="open_ticket" class="form-check-input" value="1">
                        <label class="form-check-label" for="open_ticket">{{ __('locallang.open_ticket') }}</label>
                    @else
                        <!-- Тикет открыт, можно его закрыть -->
                        <input type="checkbox" name="close_ticket" id="close_ticket" class="form-check-input" value="1">
                        <label class="form-check-label" for="close_ticket">{{ __('locallang.close_ticket') }}</label>
                    @endif
                </div>

                <div class="button-block">
                    <button type="submit" class="btn btn-primary">{{ __('locallang.submit') }}</button>
                </div>
            </form>
            <a href="{{ route('admin.tickets.index', ['status' => $status]) }}" class="btn btn-secondary">{{ __('locallang.cancel') }}</a>
        </div>
    </div>

    <script>
        // Получаем элементы
        const checkbox = document.getElementById('open_ticket') || document.getElementById('close_ticket');
        const textarea = document.getElementById('content');

        checkbox.addEventListener('change', function () {
            if (this.checked) {
                textarea.removeAttribute('required'); // Убираем требование
            } else {
                textarea.setAttribute('required', 'required'); // Добавляем требование
            }
        });
    </script>
@stop
