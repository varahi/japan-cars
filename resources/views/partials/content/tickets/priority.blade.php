@if ($ticket->priority == config('ticket.priority.low'))
    Низкий
@elseif ($ticket->priority == config('ticket.priority.middle'))
    Средний
@elseif ($ticket->priority == config('ticket.priority.high'))
    Высокий
@endif
