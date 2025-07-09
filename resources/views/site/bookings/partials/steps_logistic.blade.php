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
                                        <img src="{{ asset('/storage/' . $image->path) }}" onclick="openModal();currentSlide({{ $index + 1 }})"
                                             class="hover-shadow" alt="">
                                    </div>
                                @endforeach
                            </div>

{{--                            <div id="myModal" class="modal">--}}
{{--                                <span class="close cursor" onclick="closeModal()">&times;</span>--}}
{{--                                <div class="modal-content">--}}
{{--                                    @foreach($stage->images as $image)--}}
{{--                                        <div class="mySlides">--}}
{{--                                            <img src="{{ asset('/storage/' . $image->path) }}" style="width:100%" alt="">--}}
{{--                                        </div>--}}
{{--                                    @endforeach--}}

{{--                                    <a class="prev" onclick="plusSlides(-1)">&#10094;</a>--}}
{{--                                    <a class="next" onclick="plusSlides(1)">&#10095;</a>--}}
{{--                                </div>--}}
{{--                            </div>--}}
                        </div>
                    </div>
                @endif


            </div>
        @endforeach
    </div>
</div>
