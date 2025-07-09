@extends('layouts.app')
@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                @if ($page->title)
                    <div class="title_block">
                        <h2>{{ $page->title }}</h2>
                    </div>
                @endif

                @if ($page->id == 2)
                    <div class="btn">
                        <button id="request_transportation_btn">Запрос на транспортировку</button>
                    </div>
                @endif

                <div class="content_block">
                    <div class="news_detail">
                        @if(isset($page->image))
                            @if ($page->image)
                                <div class="news_image">
                                    <img src="{{ $page->image_url }}" alt="{{ $page->name }}">
                                </div>
                            @endif
                        @endif
                            <div class="news_content">
                                <p>{{ $page->teaser }}</p>
                                {!! $page->bodytext !!}
                                {!! $page->html !!}
                            </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
