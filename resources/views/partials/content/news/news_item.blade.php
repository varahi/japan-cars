<div class="news_item">
    <div class="date"><span>{{ $news->datetime->format(config('app.date_format')) }}</span></div>
    <a href="{{ route('news.show', $news->slug) }}">
        @if(isset($news->image))
            @if ($news->image)
                <img src="{{ $news->image_url }}" alt="{{ $news->title }}">
            @endif
        @endif
        <h4>{{ $news->title }}</h4>
    </a>
</div>
