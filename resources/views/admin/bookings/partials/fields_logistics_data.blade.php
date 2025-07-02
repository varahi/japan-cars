<div class="form-group">
    <label for="direction">{{ __('locallang.direction')  }}</label>
    <input type="text" name="direction" id="direction" value="{{ old('direction', $booking->direction ?? '') }}" class="form-control">
</div>

<div class="form-group">
    <label for="shipping_cost">{{ __('locallang.shipping_cost')  }}</label>
    <input type="text" name="shipping_cost" id="shipping_cost" value="{{ old('shipping_cost', $booking->shipping_cost ?? '') }}" class="form-control">
</div>

<div class="form-group">
    <label for="invoice_payment">{{ __('locallang.invoice_payment') }}</label>
    <input type="file" name="invoice_payment" class="form-control">
</div>
@if(isset($booking->invoice_payment))
    @if ($booking->invoice_payment)
        <a href="{{ $booking->invoice_payment }}" target="_blank">{{ __('locallang.download')  }}</a>
{{--        <img src="{{ $booking->invoice_payment }}" alt="" class="img-thumbnail" style="max-width: 320px;">--}}
        <div class="form-group">
            <label for="delete_invoice_payment">{{ __('locallang.delete_file') }}</label><br />
            <input type="checkbox" name="delete_invoice_payment" id="delete_invoice_payment" value="1">
        </div>
    @endif
@endif

<div class="form-group">
    <label for="delivery_contract">{{ __('locallang.delivery_contract') }}</label>
    <input type="file" name="delivery_contract" class="form-control">
</div>
@if(isset($booking->delivery_contract))
    @if ($booking->delivery_contract)
        <a href="{{ $booking->delivery_contract }}" target="_blank">{{ __('locallang.download')  }}</a>
        <div class="form-group">
            <label for="delete_delivery_contract">{{ __('locallang.delete_file') }}</label><br />
            <input type="checkbox" name="delete_delivery_contract" id="delete_delivery_contract" value="1">
        </div>
    @endif
@endif















