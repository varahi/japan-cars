<!DOCTYPE html>
<html>
<head>
    <title>Подтверждение Email</title>
</head>
<body>
<h1>Здравствуйте, {{ $user->name }}!</h1>
<p>Вы регистрируетесь сайте Народный Автомобиль</p>
<p>Пожалуйста, подтвердите ваш email, нажав на кнопку ниже:</p>
<a href="{{ $verificationUrl }}" style="padding: 10px 20px; background: #3490dc; color: white; text-decoration: none; border-radius: 5px;">
    Подтвердить Email
</a>
<p>Если вы не регистрировались, просто проигнорируйте это письмо.</p>
</body>
</html>
