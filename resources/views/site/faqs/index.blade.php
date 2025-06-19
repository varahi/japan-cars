@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="title_block">
                    <h2>{{ __('site.frequently_asked_questions')  }}</h2>
                </div>
            </div>

            @include('partials.content.faqs.faq_item')
            <div class="col-md-12">
                <div class="btn_block dark">
                    <a href="#">{{ __('site.ask_question')  }}</a>
                </div>
            </div>
        </div>
    </div>
@endsection
