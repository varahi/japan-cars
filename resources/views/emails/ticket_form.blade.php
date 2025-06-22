<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Новое обращение в службу поддержки</title>
</head>
<body>
<h1>Новое обращение в службу поддержки</h1>
<p><strong>Имя:</strong> {{ $fromName }}</p>
<p><strong>Email:</strong> {{ $fromEmail }}</p>
<p><strong>Заголовок сообщения:</strong> {{ $ticket->title }}</p>
<p><strong>Текст сообщения:</strong>  {!! nl2br(e($ticket->description)) !!}</p>
<p><strong>Приоритет:</strong>
    @if ($ticket->priority == config('ticket.priority.low'))
        Низкий
    @elseif ($ticket->priority == config('ticket.priority.middle'))
        Средний
    @elseif ($ticket->priority == config('ticket.priority.high'))
        Высокий
    @endif
</p>
</body>
</html>
