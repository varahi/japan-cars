@extends('layouts.main')

@section('content')
    <section id="news_main">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="title_block">
                        <h2>{{ __('site.News')  }}</h2>
                    </div>
                    <div class="owl-carousel owl-theme" id="slider_news">
                        @foreach($last_news as $news)
                            <div class="slide">
                                @include('partials.content.news.news_item')
                            </div>
                        @endforeach
                    </div>
                    <div class="btn_block">
                        <a href="{{ route('news.index') }}">{{ __('site.show_all_news')  }}</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="faq_main">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="title_block">
                        <h2>{{ __('site.frequently_asked_questions')  }}</h2>
                    </div>
                </div>

                @foreach($faqs as $item)
                    <div class="col-md-6">
                        <button class="accordion_faq">{{ $item->question }}</button>
                        <div class="panel_faq">
                            {!! $item->answer !!}
                        </div>
                    </div>

                    @if ($loop->iteration % 2 == 0)
            </div><div class="row"> <!-- Закрываем текущий ряд и открываем новый, каждые 2 элемента -->
                @endif
                @endforeach

                {{-- Закрываем последний ряд, если он неполный --}}
                @if ($faqs->count() % 2 != 0)
            </div>
            @endif

                <div class="col-md-12">
                    <div class="btn_block dark">
                        <a href="#">Задать вопрос</a>
                    </div>
                </div>

            </div>
    </section>

    <section id="main_reviews">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="title_block">
                        <h2>{{ __('site.feedback_from_our_clients')  }}</h2>
                    </div>
                    <div class="owl-carousel owl-theme" id="slider_reviews">
                        @foreach($reviews as $review)
                            @include('partials.content.reviews.review_item')
                        @endforeach
                    </div>
                    <div class="btn_block">
                        <a href="{{ route('reviews.index') }}">{{ __('site.show_all_reviews')  }}</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('partials.content.scheme_work')
    @include('partials.content.main_promo')
@endsection
