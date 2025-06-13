<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Новое обращение</title>
</head>
<body>
    <h1>Новое обращение с формы обратной связи</h1>
    <p><strong>Имя:</strong> {{ $contact->name }}</p>
    <p><strong>Email:</strong> {{ $contact->email }}</p>
    <p><strong>Сообщение:</strong></p>
    <p>{{ $contact->message }}</p>
</body>
</html>
