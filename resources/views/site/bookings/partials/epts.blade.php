<div class="epts">
    <div class="item">
        @foreach($booking->cars as $car)
            @if ($car->sbkts)
                <span>СбКТС</span> <a href="{{ $car->sbkts }}" target="_blank">Открыть</a>
            @else
                <span>СбКТС</span><p>Не готово</p>
            @endif
        @endforeach
    </div>

    <div class="item">
        @foreach($booking->cars as $car)
            @if ($car->epts)
                <span>ЭПТС</span><a href="{{ $car->epts }}" target="_blank">Открыть</a>
            @else
                <span>ЭПТС</span><p>Не готово</p>
            @endif
        @endforeach
    </div>
</div>
