@extends('layouts.main')

@section('content')
    @include('partials.content.main_page.promo_block', [
        'form_id' => 'main_form_calculate',
        'form_fields' => 'form_fields',
        'success_message' => 'success_message'
    ])
    @include('partials.content.main_page.scheme_work')
    @include('partials.content.main_page.main_news')
    @include('partials.content.main_page.main_faq')
    @include('partials.content.main_page.promo_block', [
        'form_id' => 'main_form_calculate2',
        'form_fields' => 'form_fields2',
        'success_message' => 'success_message2'
    ])
    @include('partials.content.main_page.main_reviews')
@endsection

{{-- @include('partials.content.main_page.main_promo') --}}
