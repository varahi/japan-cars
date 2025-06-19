@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="title_block">
                <h2>{{ __('site.feedback_from_our_clients')  }}</h2>
            </div>
            <div class="content_block">
                <div class="reviews_items">
                    @foreach($reviews as $review)
                        @include('partials.content.reviews.review_item')
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
