@extends('layouts.app')

@section('content')
    @if ($page->title)
        <h1>{{ $page->title }}</h1>
        <div class="content">
            {{ $page->teaser }}

            {!! $page->bodytext !!}
        </div>

        @if(isset($page->image))
            @if ($page->image)
                <img src="{{ $page->image_url }}" alt="{{ $page->name }}" class="img-thumbnail" style="max-width: 640px;">
            @endif
        @endif
    @endif
@endsection
