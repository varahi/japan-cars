@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="title_block">
                    <h2>Заказ № {{ $booking->id }}</h2>
                </div>
                <div class="content_block">
                    <div class="order_info">
                        @include('site.bookings.partials.left_column')
                        <div class="right">
                            @include('site.bookings.partials.order_info')
                            <div class="claims">
                                <a href="{{ route('user.tickets.index') }}">Претензии</a>
                            </div>
                            @include('site.bookings.partials.epts')
                        </div>
                        @include('site.bookings.partials.gallery')
                    </div>
                    <div class="form_client">
                        <h3 class="title_center">данные получателя клиента</h3>
                        @include('site.bookings.partials.customer_data')
                    </div>
                    @include('site.bookings.partials.info_logistic')
                    @include('site.bookings.partials.steps_logistic')
                </div>
            </div>
        </div>
    </div>
@endsection
