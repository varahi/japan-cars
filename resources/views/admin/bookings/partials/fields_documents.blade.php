<div class="form-group">
    <label for="documents_scans">{{ __('locallang.documents_scans') }}</label>
    <input type="file" name="documents_scans" class="form-control">
</div>
@if(isset($booking->documents_scans))
    @if ($booking->documents_scans)
        <img src="{{ asset('/storage/' . $booking->documents_scans) }}" alt="" class="img-thumbnail" style="max-width: 320px;">
    @endif
@endif


<div class="form-group">
    <label for="broker_agreement">{{ __('locallang.broker_agreement') }}</label>
    <input type="file" name="broker_agreement" class="form-control">
</div>
@if(isset($booking->broker_agreement))
    @if ($booking->broker_agreement)
        <img src="{{ asset('/storage/' . $booking->broker_agreement) }}" alt="" class="img-thumbnail" style="max-width: 320px;">
    @endif
@endif


<div class="form-group">
    <label for="passport">{{ __('locallang.passport') }}</label>
    <input type="file" name="passport" class="form-control">
</div>
@if(isset($booking->passport))
    @if ($booking->broker_agreement)
        <img src="{{ asset('/storage/' . $booking->passport) }}" alt="" class="img-thumbnail" style="max-width: 320px;">
    @endif
@endif


<div class="form-group">
    <label for="inn">{{ __('locallang.inn') }}</label>
    <input type="file" name="inn" class="form-control">
</div>
@if(isset($booking->inn))
    @if ($booking->inn)
        <img src="{{ asset('/storage/' . $booking->inn) }}" alt="" class="img-thumbnail" style="max-width: 320px;">
    @endif
@endif


<div class="form-group">
    <label for="passport">{{ __('locallang.invoice_payment') }}</label>
    <input type="file" name="invoice_payment" class="form-control">
</div>
@if(isset($booking->invoice_payment))
    @if ($booking->invoice_payment)
        <img src="{{ asset('/storage/' . $booking->invoice_payment) }}" alt="" class="img-thumbnail" style="max-width: 320px;">
    @endif
@endif


<div class="form-group">
    <label for="payment_receipt">{{ __('locallang.payment_receipt') }}</label>
    <input type="file" name="payment_receipt" class="form-control">
</div>
@if(isset($booking->payment_receipt))
    @if ($booking->payment_receipt)
        <img src="{{ asset('/storage/' . $booking->payment_receipt) }}" alt="" class="img-thumbnail" style="max-width: 320px;">
    @endif
@endif


<div class="form-group">
    <label for="signed_agreement">{{ __('locallang.signed_agreement') }}</label>
    <input type="file" name="signed_agreement" class="form-control">
</div>
@if(isset($booking->signed_agreement))
    @if ($booking->signed_agreement)
        <img src="{{ asset('/storage/' . $booking->signed_agreement) }}" alt="" class="img-thumbnail" style="max-width: 320px;">
    @endif
@endif



