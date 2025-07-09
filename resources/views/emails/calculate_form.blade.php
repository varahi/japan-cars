<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Новое обращение на расчет стоимости авто</title>
</head>
<body>
<h1>Новое обращение на расчет стоимости авто</h1>
<p><strong>Имя:</strong> {{ $feedback->name }}</p>
<p><strong>Email:</strong> {{ $feedback->email }}</p>
<p><strong>Город:</strong> {{ $feedback->city }}</p>
<p><strong>Автомобиль:</strong> {{ $feedback->brand }}</p>
<p><strong>Год:</strong> {{ $feedback->year }}</p>
<p><strong>Телефон:</strong> {{ $feedback->phone }}</p>
</body>
</html>
