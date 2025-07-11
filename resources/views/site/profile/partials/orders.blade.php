<h3 class="title_center">Мои заказы</h3>

@if($bookings->count() > 0)
    <div class="my_order">
        @foreach($bookings as $booking)
            <div class="item">
                <div class="num">
                    <span>Заказ №:</span><p>{{ $booking->id }}</p>
                </div>
                <div class="date">
                    <span>Дата заказа:</span><p>{{ $booking->date->format(config('app.date_format'))  }}</p>
                </div>
                <div class="auto">
                    <span>Автомобиль:</span>
                    <p>@foreach($booking->cars as $car){{ $car->brand }} {{ $car->model }}@endforeach</p>
                </div>
                <div class="body">
                    <span>Номер кузова:</span><p>@foreach($booking->cars as $car){{ $car->vin_number }}@endforeach</p>
                </div>
                <div class="btn">
                    <a href="{{ route('profile.booking.show', $booking) }}">Смотреть заказ</a>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="no_order">
        <p>В данный момент у вас нет заказов</p>
    </div>
@endif



