<div class="left">
    @foreach($booking->cars as $car)
        @if(isset($car->image))
            @if ($car->image)
                <div class="img">
                    <img src="{{ asset('/storage/' . $car->image) }}" alt="{{ $car->brand }}" />
                </div>
            @endif
        @endif
    @endforeach
</div>
