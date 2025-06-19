<div class="slide">
    <div class="reviews_item">
        @if(isset($review->image))
            @if ($review->image)
                <div class="image">
                    @if(isset($review->image))
                        @if ($review->image)
                            <img src="{{ asset('/storage/' . $review->image) }}" alt="{{ $review->car }}">
                        @endif
                    @endif
                </div>
            @endif
        @endif
        <div class="info">
            <div class="name">{{ $review->author }}</div>
            <div class="auto">{{ $review->car }}</div>
            <div class="city">{{ $review->city }}</div>
            <div class="date">{{ $review->date->translatedFormat('d F Y') }}.</div>
        </div>
        <div class="text">{!! $review->description !!}</div>
    </div>
</div>
