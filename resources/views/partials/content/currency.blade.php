<div class="container">
    <h1>Курсы валют по отношению к рублю</h1>

    @if (isset($error))
        <div class="alert alert-danger">{{ $error }}</div>
    @else
        <ul>
            @foreach ($exchangeRates as $currency => $rate)
                <li>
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
