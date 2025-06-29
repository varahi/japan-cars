{{-- resources/views/vendor/notifications/email.blade.php --}}
    <!DOCTYPE html>
<html>
<head>
    <title>Email Verification</title>
</head>
<body>
<h1>Подтвердите ваш Email</h1>
<p>Добро пожаловать! Нажмите на кнопку ниже, чтобы подтвердить свой адрес электронной почты:</p>
<a href="{{ $actionUrl }}">{{ $actionText }}</a>
</body>
</html>
