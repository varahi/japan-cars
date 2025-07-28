<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
@include('layouts.page_head')

<body>
@include('partials.header.main_page', ['class' => 'page'])
@include('partials.header.header_mobile')

<!-- Content start -->
<section id="content_page">
    @include('partials.messages.message')
    @yield('content')
</section>
<!-- Content end -->

@include('partials.footer.footer')
@include('partials.footer.copyright')

@include('partials.forms.backcall_modal')
@include('partials.forms.request_modal')
@include('partials.forms.request_transportation_modal')
@include('layouts.calculate_auto')
@include('layouts.page_scripts')
@include('layouts.metrika')
</body>
</html>

{{--@include('partials.forms.calculate_modal')
@include('partials.forms.calculate_modal_footer')
@include('partials.forms.currencies_modal')--}}
