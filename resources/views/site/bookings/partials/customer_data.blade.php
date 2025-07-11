<div class="items">
    <div class="item">

{{--        @if ($car->invoice)--}}
{{--            <div>--}}
{{--                <span>{{ __('locallang.invoice')  }}:</span>--}}
{{--                <p>--}}
{{--                    <a class="open" target="_blank" href="{{ $car->invoice }}">Открыть</a>--}}
{{--                </p>--}}
{{--            </div>--}}
{{--        @endif--}}

        @include('site.bookings.forms.invoice')
        @include('site.bookings.forms.statement')
        @include('site.bookings.forms.invoice_receipt')
        @include('site.bookings.forms.additional_fields')
    </div>
    <div class="item">
        <div class="upload">
            <span>{{ __('locallang.passport') }}</span>
            @include('site.bookings.forms.passport_1')
            @include('site.bookings.forms.passport_2')
            @include('site.bookings.forms.passport_3')
            @include('site.bookings.forms.passport_4')
            @include('site.bookings.forms.snils')
            @include('site.bookings.forms.inn')
        </div>
    </div>
    <div class="item">
        @include('site.bookings.forms.broker_agreement')
        @include('site.bookings.forms.payment_receipt')
    </div>
    <div class="item">
        @include('site.bookings.forms.glonass')
        @include('site.bookings.forms.registration_type')
    </div>
</div>

@include('site.bookings.forms.scripts')
