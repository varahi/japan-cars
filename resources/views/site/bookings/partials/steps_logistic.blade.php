<div class="steps_logistic">
    <h3 class="title_center">Этапы логистики</h3>

    <div class="items">
        @foreach($booking->stages as $stage)
            <div class="item">
                <div class="point">
                    <span></span>
                </div>
                @if ($stage->date)
                    <div class="date">
                        <span>{{ \Carbon\Carbon::parse($stage->date)->format('m.d.Y') }}</span>
                    </div>
                @endif
                <div class="name">
                    <span>{{ $stage->stageList->title }}</span>
                </div>

                @if ($stage->images)
                    <div class="img">
                        <div class="main_gallery">
                            <div class="gallery2">
                                @foreach($stage->images as $index => $image)
                                    <div class="gallery__item">
                                        <img src="{{ asset('/storage/' . $image->path) }}" alt="">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</div>
