<div class="form-group">
    <label for="vin_number">{{ __('locallang.vin_number')  }}</label>
    <input type="text" name="vin_number" id="vin_number" value="{{ old('vin_number', $car->vin_number ?? '') }}" class="form-control">
</div>

<div class="form-group">
    <label for="datetime">{{ __('locallang.purchase_date')  }}</label>
{{--    <input type="datetime-local"--}}
{{--           name="purchase_date"--}}
{{--           value="{{ old('purchase_date', $car->purchase_date ? $car->purchase_date->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}"--}}
{{--           class="form-control date-calendar">--}}

    <input type="text"
           name="purchase_date"
           id="datepicker"
           class="form-control date-calendar date-picker"
           placeholder="дд.мм.гггг чч:мм"
           value="{{ old('date', $car->purchase_date ? $car->purchase_date->setTimezone(config('app.timezone'))->format(config('app.datetime_format')) :
                now()->setTimezone(config('app.timezone'))->format(config('app.datetime_format'))) }}">

    @error('purchase_date') <div class="text-danger">{{ $message }}</div> @enderror
</div>

<div class="form-group">
    <label for="auction">{{ __('locallang.auction')  }}</label>
    <input type="text" name="auction" id="auction" value="{{ old('auction', $car->auction ?? '') }}" class="form-control">
</div>

<div class="form-group">
    <label for="lot_number">{{ __('locallang.lot_number')  }}</label>
    <input type="text" name="lot_number" id="lot_number" value="{{ old('lot_number', $car->lot_number ?? '') }}" class="form-control">
</div>

{{--<div class="form-group">--}}
{{--    <label for="price">{{ __('locallang.price') }}</label>--}}
{{--    <input type="text" id="price" name="price" class="form-control"--}}
{{--           value="{{ old('price', optional($model)->price) }}"--}}
{{--           placeholder="{{ __('locallang.enter_price') }}" step="1">--}}
{{--    @error('price')--}}
{{--    <span class="text-danger">{{ $message }}</span>--}}
{{--    @enderror--}}
{{--</div>--}}


<div class="form-group">
    <label for="price">{{ __('locallang.price')  }}</label>
    <input type="text" name="price" id="price" value="{{ old('price', $car->price ?? '') }}" class="form-control">
</div>

<div class="form-group">
    <label for="price_currency">{{ __('locallang.currency') }}</label>
    <select id="price_currency" name="price_currency" class="form-control">
        @php
            // Массив доступных валют
            $currencies = ['JPY', 'CNY', 'KRW', 'USD', 'EUR', 'AED', 'RUB'];
        @endphp

        @foreach($currencies as $currency)
            <option value="{{ $currency }}" {{ (old('price_currency', optional($model)->price_currency) == $currency) ? 'selected' : '' }}>
                {{ $currency }}
            </option>
        @endforeach
    </select>
    @error('price_currency')
    <span class="text-danger">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <label for="ship">{{ __('locallang.ship')  }}</label>
    <input type="text" name="ship" id="ship" value="{{ old('ship', $car->ship ?? '') }}" class="form-control">
</div>

<div class="form-group">
    <label for="datetime">{{ __('locallang.loading_date')  }}</label>
{{--    <input type="datetime-local" name="loading_date"--}}
{{--           value="{{ old('loading_date', $car->loading_date ? $car->loading_date->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}"--}}
{{--           class="form-control date-calendar">--}}

    <input type="text"
           name="loading_date"
           id="datepicker"
           class="form-control date-calendar date-picker"
           placeholder="дд.мм.гггг чч:мм"
           value="{{ old('date', $car->loading_date ? $car->loading_date->setTimezone(config('app.timezone'))->format(config('app.datetime_format')) :
                now()->setTimezone(config('app.timezone'))->format(config('app.datetime_format'))) }}">

    @error('loading_date') <div class="text-danger">{{ $message }}</div> @enderror
</div>

<div class="form-group">
    <label for="datetime">{{ __('locallang.unloading_date')  }}</label>

{{--    <input type="datetime-local"--}}
{{--           name="unloading_date"--}}
{{--           value="{{ old('unloading_date', $car->unloading_date ? $car->unloading_date->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}"--}}
{{--           class="form-control date-calendar">--}}

    <input type="text"
           name="unloading_date"
           id="datepicker"
           class="form-control date-calendar date-picker"
           placeholder="дд.мм.гггг чч:мм"
           value="{{ old('date', $car->unloading_date ? $car->unloading_date->setTimezone(config('app.timezone'))->format(config('app.datetime_format')) :
                now()->setTimezone(config('app.timezone'))->format(config('app.datetime_format'))) }}">

    @error('unloading_date') <div class="text-danger">{{ $message }}</div> @enderror
</div>

<div class="form-group">
    <label for="auction">{{ __('locallang.broker')  }}</label>
    <input type="text" name="broker" id="broker" value="{{ old('broker', $car->broker ?? '') }}" class="form-control">
</div>

<div class="form-group">
    <label for="auction">{{ __('locallang.transport_type')  }}</label>
    <input type="text" name="transport_type" id="transport_type"
           value="{{ old('transport_type', $car->transport_type ?? '') }}"
           class="form-control">
</div>

<div class="form-group">
    <label for="sbkts">{{ __('locallang.sbkts') }}</label>
    <input type="file" name="sbkts" class="form-control">
</div>
@if(isset($car->sbkts))
    @if ($car->sbkts)
        <a href="{{ $car->sbkts }}" target="_blank">{{ __('locallang.download')  }}</a>
        <div class="form-group">
            <label for="delete_sbkts">{{ __('locallang.delete_file') }}</label><br />
            <input type="checkbox" name="delete_sbkts" id="delete_sbkts" value="1">
        </div>
    @endif
@endif

<div class="form-group">
    <label for="epts">{{ __('locallang.epts') }}</label>
    <input type="file" name="epts" class="form-control">
</div>
@if(isset($car->epts))
    @if ($car->epts)
        <a href="{{ $car->epts }}" target="_blank">{{ __('locallang.download')  }}</a>
        <div class="form-group">
            <label for="delete_epts">{{ __('locallang.delete_file') }}</label><br />
            <input type="checkbox" name="delete_epts" id="delete_epts" value="1">
        </div>
    @endif
@endif


