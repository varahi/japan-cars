<div class="info_logistic">
    <h3 class="title_center">информация о логистике</h3>
    <div class="items">
        <div class="item">
            <h4>{{ __('locallang.direction')  }}</h4>
            @if ($booking->direction)
                <span>{{ $booking->direction }}</span>
            @else
                <span>Не указано</span>
            @endif
        </div>

        <div class="item">
            <h4>{{ __('locallang.shipping_cost')  }}</h4>
            @if ($booking->shipping_cost)
                <span>{{ number_format($booking->shipping_cost, 0, '.', ' ') }}  руб.</span>
            @else
                <span>Не указано</span>
            @endif

        </div>

        <div class="item">
            <h4>счёт на оплату</h4>
            @if(isset($booking->invoice_payment))
                @if ($booking->invoice_payment)
                    <span><a href="{{ $booking->invoice_payment }}" target="_blank">{{ __('locallang.download')  }}</a></span>
                @endif
            @else
                <span>Недоступен</span>
            @endif
        </div>

        <div class="item">
            <h4>договор на доставку</h4>
            @if(isset($booking->delivery_contract))
                @if ($booking->delivery_contract)
                    <span><a href="{{ $booking->delivery_contract }}" target="_blank">{{ __('locallang.download')  }}</a></span>
                @endif
            @else
                <span>Недоступен</span>
            @endif
        </div>
    </div>
</div>
