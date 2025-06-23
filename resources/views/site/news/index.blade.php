@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="title_block">
                    <h2>{{ __('site.News')  }}</h2>
                </div>
                <div class="content_block">
                    <div class="news_items">
                        @foreach($newses as $news)
                            @include('partials.content.news.news_item')
                        @endforeach
                    </div>
                    {{ $newses->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
