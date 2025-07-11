<div class="info">
    @foreach($booking->cars as $car)
        <div>
            <span>Заказ №:</span><p>{{ $booking->id }}</p>
        </div>
        <div>
            <span>Автомобиль:</span><p>{{ $car->brand }} {{ $car->model }}</p>
        </div>
        <div>
            <span>Номер кузова:</span><p>{{ $car->vin_number }}</p>
        </div>

        @if ($car->purchase_date)
            <div>
                <span>Дата покупки:</span><p>{{ $car->purchase_date->format(config('app.date_format')) }}</p>
            </div>
        @endif

        <div>
            <span>Аукцион:</span><p>{{ $car->auction }}</p>
        </div>
        <div>
            <span>Номер лота:</span><p>{{ $car->lot_number }}</p>
        </div>
        <div>
            <span>Стоимость:</span><p>{{ $car->price }}</p>
        </div>

        @if ($car->loading_date)
            <div>
                <span>Дата погрузки:</span><p>{{ $car->loading_date->format(config('app.date_format')) }}</p>
            </div>
        @endif

        @if ($car->unloading_date)
            <div>
                <span>Дата выгрузки:</span><p>{{ $car->unloading_date->format(config('app.date_format')) }}</p>
            </div>
        @endif

        <div>
            <span>Брокер:</span><p>{{ $car->broker }}</p>
        </div>

        <div>
            <span>Тип транспорта:</span><p>{{ $car->transport_type }}</p>
        </div>

        @if ($car->ship)
            <div>
                <span>Теплоход:</span><p>{{ $car->ship }}</p>
            </div>
        @endif

        @if ($car->invoice)
            <div>
                <span>{{ __('locallang.invoice')  }}:</span>
                <p>
                    <a class="open" target="_blank" href="{{ $car->invoice }}">Открыть</a>
                </p>
            </div>
        @endif

    @endforeach
</div>
