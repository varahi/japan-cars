@extends('layouts.app')
@section('content')
    @if ($page->title)
        <h1>{{ $page->title }}</h1>
        <div class="content">
            {{ $page->teaser }}
            @if(isset($page->image))
                @if ($page->image)
                    <div class="image" style="float: left; margin-right: 15px;">
                        <img src="{{ $page->image_url }}" alt="{{ $page->name }}" class="img-thumbnail" style="max-width: 640px;">
                    </div>
                    <div style="clear: both"></div>
                @endif
            @endif
            {!! $page->bodytext !!}
        </div>
    @endif
@endsection
