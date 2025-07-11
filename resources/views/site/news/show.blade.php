@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="title_block">
                    <h2>{{ $news->title  }}</h2>
                </div>
                <div class="content_block">
                    <div class="news_detail">
                        @if(isset($news->image))
                            @if ($news->image)
                                <div class="news_image">
                                    <div class="date"><span>{{ $news->datetime->format(config('app.date_format')) }}</span></div>
                                    <img src="{{ $news->image_url }}" alt="{{ $news->title }}">
                                </div>
                            @endif
                        @endif
                        <div class="news_content">
                            @if($news->teaser)<p>{{ $news->teaser }}</p>@endif
                            @if($news->bodytext){!! $news->bodytext !!}@endif
                                {!! $news->html !!}
                        </div>
                            <div class="btn_block_news">
                                <a href="{{ route('news.index') }}">{{ __('locallang.view_all_news') }}</a>
                            </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
