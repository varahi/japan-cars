<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Новый ответ от пользователя в службу поддержки</title>
</head>
<body>
<h1>Новый ответ от пользователя в службу поддержки</h1>
<p><strong>Имя:</strong> {{ $fromName }}</p>
<p><strong>Заголовок вопроса:</strong> {{ $ticket->title }}</p>
<p><strong>Текст вопроса:</strong>  {!! nl2br(e($ticket->description)) !!}</p>
<p><strong>Текст ответа:</strong>  {!! nl2br(e($answer)) !!}</p>
</body>
</html>
