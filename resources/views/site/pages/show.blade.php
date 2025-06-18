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
                <div class="content_block">
                    <div class="news_detail">
                        @if(isset($page->image))
                            @if ($page->image)
                                <div class="news_image">
                                    <img src="{{ $page->image_url }}" alt="{{ $page->name }}">
                                </div>
                                <div style="clear: both"></div>
                            @endif
                        @endif
                        @if ($page->teaser)
                            <div class="news_content">
                                <p>{{ $page->teaser }}</p>
                                {!! $page->bodytext !!}
                                {{ $page->html  }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
