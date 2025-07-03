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
