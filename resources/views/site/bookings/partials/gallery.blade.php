@foreach ($booking->cars as $car)
    @if(isset($carImages[$car->id]) && $carImages[$car->id]->isNotEmpty())
        <div class="gallery">
            <div class="items">
            @foreach ($carImages[$car->id] as $index => $image)
                <div class="column">
                    <img src="{{ asset('storage/' . $image->path) }}" alt="{{ $car->title }}" onclick="openModal();currentSlide({{ $index + 1 }})" class="hover-shadow">
                </div>
            @endforeach
            </div>
            <div id="myModal" class="modal">
                <span class="close cursor" onclick="closeModal()">&times;</span>
                <div class="modal-content">
                    @foreach ($carImages[$car->id] as $image)
                        <div class="mySlides">
                            <img src="{{ asset('storage/' . $image->path) }}" alt="{{ $car->title }}" style="width:100%">
                        </div>
                    @endforeach
                        <a class="prev" onclick="plusSlides(-1)">&#10094;</a>
                        <a class="next" onclick="plusSlides(1)">&#10095;</a>
                </div>
            </div>
        </div>
    @endif
@endforeach
