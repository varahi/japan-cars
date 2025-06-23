<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
@include('layouts.page_head')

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
@include('layouts.page_scripts')
</body>
</html>
