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
@endsection
