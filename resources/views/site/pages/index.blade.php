@extends('layouts.main')

@section('content')
    @include('partials.content.main_page.promo_block')
    @include('partials.content.main_page.scheme_work')
    @include('partials.content.main_page.main_news')
    @include('partials.content.main_page.main_faq')
    @include('partials.content.main_page.main_reviews')
@endsection

{{-- @include('partials.content.main_page.main_promo') --}}
