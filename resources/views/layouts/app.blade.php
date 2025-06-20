<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($page->seo->seo_title) ? $page->seo->seo_title : env('SEO_TITLE') }}</title>
    <meta name="description" content="{{ isset($page->seo->seo_description) ? $page->seo->seo_description : env('SEO_DESCRIPTION') }}">
    <meta property="og:title" content="{{ isset($page->seo->og_title) ? $page->seo->og_title : env('SEO_TITLE') }}" />
    <meta name="og:description" content="{{ isset($page->seo->og_description) ? $page->seo->og_description : env('SEO_DESCRIPTION') }}">

    <link href="{{ asset('site/css/bootstrap.css') }}" rel="stylesheet">
    <link href="{{ asset('site/css/style.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('site/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('site/css/owl.theme.default.min.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Mulish:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
</head>
<body>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@include('partials.header.main_page', ['class' => 'page'])
@include('partials.header.header_mobile')

<!-- Content start -->
<section id="content_page">
    @yield('content')
</section>
<!-- Content end -->

@include('partials.footer.footer')
@include('partials.footer.copyright')

@include('partials.forms.backcall_modal')
@include('partials.forms.request_modal')
@include('partials.forms.calculate_modal')
@include('partials.forms.currencies_modal')

<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="{{ asset('site/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('site/js/owl.carousel.min.js') }}"></script>
<script src="{{ asset('site/js/script.js') }}"></script>

</body>
</html>
