<div class="form-group">
    <label for="bank_agreement">{{ __('locallang.bank_agreement') }}</label>
    <input type="file" name="bank_agreement" class="form-control">
</div>
@if(isset($booking->bank_agreement))
    @if ($booking->bank_agreement)
        <a href="{{ $booking->bank_agreement }}" target="_blank">{{ __('locallang.download')  }}</a>
        <div class="form-group">
            <label for="delete_bank_agreement">{{ __('locallang.delete_file') }}</label><br />
            <input type="checkbox" name="delete_bank_agreement" id="delete_bank_agreement" value="1">
        </div>
    @endif
@endif
<hr />

<div class="form-group">
    <label for="statement">{{ __('locallang.statement') }}</label>
    <input type="file" name="statement" class="form-control">
</div>
@if(isset($booking->statement))
    @if ($booking->statement)
        <a href="{{ $booking->statement }}" target="_blank">{{ __('locallang.download')  }}</a>
        <div class="form-group">
            <label for="delete_statement">{{ __('locallang.delete_file') }}</label><br />
            <input type="checkbox" name="delete_statement" id="delete_statement" value="1">
        </div>
    @endif
@endif
<hr />

<div class="form-group">
    <label for="invoice_receipt ">{{ __('locallang.invoice_receipt') }}</label>
    <input type="file" name="invoice_receipt" class="form-control">
</div>
@if(isset($booking->invoice_receipt))
    @if ($booking->invoice_receipt)
        <a href="{{ $booking->invoice_receipt }}" target="_blank">{{ __('locallang.download')  }}</a>
        <div class="form-group">
            <label for="delete_invoice_receipt">{{ __('locallang.delete_file') }}</label><br />
            <input type="checkbox" name="delete_invoice_receipt" id="delete_invoice_receipt" value="1">
        </div>
    @endif
@endif
<hr />

<div class="form-group">
    <label for="passport_1">{{ __('locallang.passport_1') }}</label>
    <input type="file" name="passport_1" class="form-control">
</div>
@if(isset($booking->passport_1))
    @if ($booking->passport_1)
        <a href="{{ $booking->passport_1 }}" target="_blank">{{ __('locallang.download')  }}</a>
        <div class="form-group">
            <label for="delete_passport_1">{{ __('locallang.delete_file') }}</label><br />
            <input type="checkbox" name="delete_passport_1" id="delete_passport_1" value="1">
        </div>
    @endif
@endif

<div class="form-group">
    <label for="passport_2">{{ __('locallang.passport_2') }}</label>
    <input type="file" name="passport_2" class="form-control">
</div>
@if(isset($booking->passport_2))
    @if ($booking->passport_2)
        <a href="{{ $booking->passport_2 }}" target="_blank">{{ __('locallang.download')  }}</a>
        <div class="form-group">
            <label for="delete_passport_2">{{ __('locallang.delete_file') }}</label><br />
            <input type="checkbox" name="delete_passport_2" id="delete_passport_2" value="1">
        </div>
    @endif
@endif

<div class="form-group">
    <label for="passport_3">{{ __('locallang.passport_3') }}</label>
    <input type="file" name="passport_3" class="form-control">
</div>
@if(isset($booking->passport_3))
    @if ($booking->passport_3)
        <a href="{{ $booking->passport_3 }}" target="_blank">{{ __('locallang.download')  }}</a>
        <div class="form-group">
            <label for="delete_passport_3">{{ __('locallang.delete_file') }}</label><br />
            <input type="checkbox" name="delete_passport_3" id="delete_passport_3" value="1">
        </div>
    @endif
@endif

<div class="form-group">
    <label for="passport_4">{{ __('locallang.passport_4') }}</label>
    <input type="file" name="passport_4" class="form-control">
</div>
@if(isset($booking->passport_4))
    @if ($booking->passport_4)
        <a href="{{ $booking->passport_4 }}" target="_blank">{{ __('locallang.download')  }}</a>
        <div class="form-group">
            <label for="delete_passport_4">{{ __('locallang.delete_file') }}</label><br />
            <input type="checkbox" name="delete_passport_4" id="delete_passport_4" value="1">
        </div>
    @endif
@endif
<hr />

<div class="form-group">
    <label for="inn">{{ __('locallang.inn') }}</label>
    <input type="file" name="inn" class="form-control">
</div>
@if(isset($booking->inn))
    @if ($booking->inn)
        <a href="{{ $booking->inn }}" target="_blank">{{ __('locallang.download')  }}</a>
        <div class="form-group">
            <label for="delete_inn">{{ __('locallang.delete_file') }}</label><br />
            <input type="checkbox" name="delete_inn" id="delete_inn" value="1">
        </div>
    @endif
@endif

<div class="form-group">
    <label for="snils">{{ __('locallang.snils') }}</label>
    <input type="file" name="snils" class="form-control">
</div>
@if(isset($booking->snils))
    @if ($booking->snils)
        <a href="{{ $booking->snils }}" target="_blank">{{ __('locallang.download')  }}</a>
        <div class="form-group">
            <label for="delete_snils">{{ __('locallang.delete_file') }}</label><br />
            <input type="checkbox" name="delete_snils" id="delete_snils" value="1">
        </div>
    @endif
@endif

<div class="form-group">
    <label for="broker_agreement">{{ __('locallang.broker_agreement') }}</label>
    <input type="file" name="broker_agreement" class="form-control">
</div>
@if(isset($booking->broker_agreement))
    @if ($booking->broker_agreement)
        <a href="{{ $booking->broker_agreement }}" target="_blank">{{ __('locallang.download')  }}</a>
        {{--        <img src="{{ $booking->broker_agreement }}" alt="" class="img-thumbnail" style="max-width: 320px;">--}}
        <div class="form-group">
            <label for="delete_broker_agreement">{{ __('locallang.delete_file') }}</label><br />
            <input type="checkbox" name="delete_broker_agreement" id="delete_broker_agreement" value="1">
        </div>
    @endif
@endif

<div class="form-group">
    <label for="payment_receipt">Квитанция об оплате пошлины</label>
    <input type="file" name="payment_receipt" class="form-control">
</div>
@if(isset($booking->payment_receipt))
    @if ($booking->payment_receipt)
        <a href="{{ $booking->payment_receipt }}" target="_blank">{{ __('locallang.download')  }}</a>
        <div class="form-group">
            <label for="delete_payment_receipt">{{ __('locallang.delete_file') }}</label><br />
            <input type="checkbox" name="delete_payment_receipt" id="delete_payment_receipt" value="1">
        </div>
    @endif
@endif


{{--<div class="form-group">--}}
{{--    <label for="additional_1">{{ __('locallang.additional_1') }}</label>--}}
{{--    <input type="file" name="additional_1" class="form-control">--}}
{{--</div>--}}
{{--@if(isset($booking->additional_1))--}}
{{--    @if ($booking->additional_1)--}}
{{--        <a href="{{ $booking->additional_1 }}" target="_blank">{{ __('locallang.download')  }}</a>--}}
{{--        <div class="form-group">--}}
{{--            <label for="delete_additional_1">{{ __('locallang.delete_file') }}</label><br />--}}
{{--            <input type="checkbox" name="delete_additional_1" id="delete_additional_1" value="1">--}}
{{--        </div>--}}
{{--    @endif--}}
{{--@endif--}}

{{--<div class="form-group">--}}
{{--    <label for="additional_2">{{ __('locallang.additional_2') }}</label>--}}
{{--    <input type="file" name="additional_2" class="form-control">--}}
{{--</div>--}}
{{--@if(isset($booking->additional_2))--}}
{{--    @if ($booking->additional_2)--}}
{{--        <a href="{{ $booking->additional_2 }}" target="_blank">{{ __('locallang.download')  }}</a>--}}
{{--        <div class="form-group">--}}
{{--            <label for="delete_additional_2">{{ __('locallang.delete_file') }}</label><br />--}}
{{--            <input type="checkbox" name="delete_additional_2" id="delete_additional_2" value="1">--}}
{{--        </div>--}}
{{--    @endif--}}
{{--@endif--}}

{{--<div class="form-group">--}}
{{--    <label for="additional_3">{{ __('locallang.additional_3') }}</label>--}}
{{--    <input type="file" name="additional_3" class="form-control">--}}
{{--</div>--}}
{{--@if(isset($booking->additional_3))--}}
{{--    @if ($booking->additional_3)--}}
{{--        <a href="{{ $booking->additional_3 }}" target="_blank">{{ __('locallang.download')  }}</a>--}}
{{--        <div class="form-group">--}}
{{--            <label for="delete_additional_3">{{ __('locallang.delete_file') }}</label><br />--}}
{{--            <input type="checkbox" name="delete_additional_3" id="delete_additional_3" value="1">--}}
{{--        </div>--}}
{{--    @endif--}}
{{--@endif--}}
