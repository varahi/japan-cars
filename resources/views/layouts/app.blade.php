<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($page->seo->seo_title) ? $page->seo->seo_title : 'Default Title' }}</title>
    <meta name="description" content="{{ isset($page->seo->seo_description) ? $page->seo->seo_description : 'Default Description' }}">
    <meta property="og:title" content="{{ isset($page->seo->og_title) ? $page->seo->og_title : 'Default Title' }}" />
    <meta name="og:description" content="{{ isset($page->seo->og_description) ? $page->seo->og_description : 'Default Description' }}">
    <link rel="canonical" href="">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header>
{{--    @include('layouts.navigation')--}}
    @include('partials.top_navigation')
    @include('partials.login_navigation')
</header>

<main>
{{--    {{ $slot }}--}}
    @yield('content')
</main>

<footer>
    <p>© {{ date('Y') }} Мой Сайт</p>
</footer>
</body>
</html>
