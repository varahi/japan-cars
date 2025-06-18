@extends('layouts.app')
@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                @if(isset($page->image))
                    @if ($page->image)
                        <div class="image" style="float: left; margin-right: 15px;">
                            <img src="{{ $page->image_url }}" alt="{{ $page->name }}">
                        </div>
                        <div style="clear: both"></div>
                    @endif
                @endif
                @if ($page->title)
                    <h1>{{ $page->title }}</h1>
                @endif
                @if ($page->teaser)
                        <p>{{ $page->teaser }}</p>
                        {!! $page->bodytext !!}
                @endif
            </div>
        </div>
    </div>

@endsection
