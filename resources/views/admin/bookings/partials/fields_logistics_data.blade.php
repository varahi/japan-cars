<div class="form-group">
    <label for="direction">{{ __('locallang.direction')  }}</label>
    <input type="text" name="direction" id="direction" value="{{ old('brand', $booking->direction ?? '') }}" class="form-control">
</div>

<div class="form-group">
    <label for="shipping_cost">{{ __('locallang.shipping_cost')  }}</label>
    <input type="text" name="shipping_cost" id="shipping_cost" value="{{ old('brand', $booking->shipping_cost ?? '') }}" class="form-control">
</div>

<div class="form-group">
    <label for="invoice_payment">{{ __('locallang.invoice_payment') }}</label>
    <input type="file" name="invoice_payment" class="form-control">
</div>
@if(isset($booking->invoice_payment))
    @if ($booking->invoice_payment)
        <img src="{{ $booking->invoice_payment }}" alt="" class="img-thumbnail" style="max-width: 320px;">
        <div class="form-group">
            <label for="delete_invoice_payment">{{ __('locallang.delete_file') }}</label><br />
            <input type="checkbox" name="delete_invoice_payment" id="delete_invoice_payment" value="1">
        </div>
    @endif
@endif

{{--<div class="form-group">--}}
{{--    <label for="broker_agreement">{{ __('locallang.broker_agreement') }}</label>--}}
{{--    <input type="file" name="broker_agreement" class="form-control">--}}
{{--</div>--}}
{{--@if(isset($booking->broker_agreement))--}}
{{--    @if ($booking->broker_agreement)--}}
{{--        <img src="{{ $booking->broker_agreement }}" alt="" class="img-thumbnail" style="max-width: 320px;">--}}
{{--        <div class="form-group">--}}
{{--            <label for="delete_broker_agreement">{{ __('locallang.delete_file') }}</label><br />--}}
{{--            <input type="checkbox" name="delete_broker_agreement" id="delete_broker_agreement" value="1">--}}
{{--        </div>--}}
{{--    @endif--}}
{{--@endif--}}

<div class="form-group">
    <label for="signed_agreement">{{ __('locallang.signed_agreement') }}</label>
    <input type="file" name="signed_agreement" class="form-control">
</div>
@if(isset($booking->signed_agreement))
    @if ($booking->signed_agreement)
        <img src="{{ $booking->signed_agreement }}" alt="" class="img-thumbnail" style="max-width: 320px;">
        <div class="form-group">
            <label for="delete_signed_agreement">{{ __('locallang.delete_file') }}</label><br />
            <input type="checkbox" name="delete_signed_agreement" id="delete_signed_agreement" value="1">
        </div>
    @endif
@endif















