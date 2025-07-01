<div id="currencies_modal" class="cr_modal">
    <div class="currencies-content">
        <span class="currencies_close">&times;</span>
        <div id="calculate_form">
            <h3>курсы валют</h3>
            @if (isset($error))
                <div class="alert alert-danger">{{ $error }}</div>
            @else
                <ul class="currencies">
                    @foreach ($exchangeRates as $currency => $rate)
                        <li class="currency-item">
                            @switch($currency)
                                @case('JPY')
                                    Ена (JPY): {{ $rate }} руб.
                                    @break
                                @case('KRW')
                                    Воны (KRW): {{ $rate }} руб.
                                    @break
                                @case('USD')
                                    Доллар (USD): {{ $rate }} руб.
                                    @break
                                @case('EUR')
                                    Евро (EUR): {{ $rate }} руб.
                                    @break
                                @case('CNY')
                                    Юани (CNY): {{ $rate }} руб.
                                    @break
                            @endswitch
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</div>
