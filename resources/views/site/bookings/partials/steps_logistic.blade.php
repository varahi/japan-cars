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
                <div class="img">
                    @if(isset($stage->image))
                        @if ($stage->image)
                            <a href="{{ asset('/storage/' . $stage->image) }}" target="_blank">Смотреть фото</a>
                        @endif
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>
