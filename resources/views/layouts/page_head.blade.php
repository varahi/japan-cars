<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $page->seo->seo_title ?? $seoTitle ?? env('SEO_TITLE')}}</title>
    <meta name="description" content="{{ $page->seo->seo_description ?? $seoDescription ?? ''}}">
    <meta property="og:title" content="{{ $page->seo->seo_title ?? $seoTitle ?? env('SEO_TITLE')}}" />
    <meta name="og:description" content="{{ $page->seo->seo_description ?? $seoDescription ?? ''}}">
    @if(isset($seoImage))
    @if($seoImage)
        <meta property="og:image" content="{{ $seoImage }}">
    @endif
    @endif
    <link href="{{ asset('site/css/bootstrap.css') }}" rel="stylesheet">
    <link href="{{ asset('site/css/style.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('site/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('site/css/owl.theme.default.min.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Mulish:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('site/css/toastr.min.css') }}" />
    <script src="{{ asset('site/js/libs/jquery-3.4.1.min.js') }}"></script>
    <script src="{{ asset('site/js/libs/toastr.min.js') }}"></script>
    <script src="{{ asset('site/js/libs/inputmask.min.js') }}"></script>
</head>

{{--    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />--}}
{{--    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>--}}
{{--    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>--}}
{{--    <script src="https://cdnjs.cloudflare.com/ajax/libs/inputmask/4.0.9/inputmask/inputmask.min.js"></script>--}}
