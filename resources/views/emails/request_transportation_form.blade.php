<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Новый запрос на транспортировку авто</title>
</head>
<body>
<h1>Новый запрос на транспортировку авто</h1>
<p><strong>ФИО:</strong> {{ $feedback->name }}</p>
<p><strong>Телефон:</strong> {{ $feedback->phone }}</p>
<p><strong>Автомобиль:</strong> {{ $feedback->car }}</p>
<p><strong>Тип автомобиля:</strong> {{ $feedback->car_type }}</p>
<p><strong>Направление доставки:</strong> {{ $feedback->delivery_direction }}</p>
<p><strong>Стоимость:</strong> {{ $feedback->price }}</p>
<p><strong>Описание заявки:</strong> {{ $feedback->message }}</p>
</body>
</html>
