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

    <link href="{{ asset('site/css/bootstrap.css') }}" rel="stylesheet">
    <link href="{{ asset('site/css/style.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('site/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('site/css/owl.theme.default.min.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Mulish:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
</head>
<body>

{{--<header>--}}
{{--    @include('layouts.navigation')--}}
{{--    @include('partials.top_navigation')--}}
{{--    @include('partials.login_navigation')--}}
{{--</header>--}}

{{--<main>--}}
{{--    {{ $slot }}--}}
{{--    @yield('content')--}}
{{--</main>--}}

@include('partials.header.main_page')
@include('partials.header.header_mobile')
@include('partials.header.main_head')

<!-- Content start -->
@include('partials.content.news_main')
@include('partials.content.faq_main')
@include('partials.content.main_reviews')
@include('partials.content.scheme_work')
@include('partials.content.main_promo')
<!-- Content end -->

@include('partials.footer.footer')
@include('partials.footer.copyright')

<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="{{ asset('site/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('site/js/owl.carousel.min.js') }}"></script>
<script src="{{ asset('site/js/script.js') }}"></script>


</body>
</html>
