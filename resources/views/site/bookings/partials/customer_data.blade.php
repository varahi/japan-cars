<div class="items">
    <div class="item">
        @include('site.bookings.forms.broker_agreement')
        @include('site.bookings.forms.bank_agreement')
        @include('site.bookings.forms.statement')
    </div>
    <div class="item">
        <div class="upload">
            <span>{{ __('locallang.passport') }}</span>
            @include('site.bookings.forms.passport_1')
            @include('site.bookings.forms.passport_2')
            @include('site.bookings.forms.passport_3')
            @include('site.bookings.forms.passport_4')
            @include('site.bookings.forms.inn')
            @include('site.bookings.forms.snils')
        </div>
    </div>
    <div class="item">
        @include('site.bookings.forms.invoice_receipt')
        @include('site.bookings.forms.payment_receipt')
        @include('site.bookings.forms.additional_fields')
    </div>
    <div class="item">
        @include('site.bookings.forms.glonass')
        @include('site.bookings.forms.registration_type')
    </div>
</div>

@include('site.bookings.forms.scripts')
