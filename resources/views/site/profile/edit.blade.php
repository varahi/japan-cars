@extends('layouts.app')

@section('content')

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="title_block">
                <h2>{{ __('Profile') }}</h2>
            </div>

            <a href="{{ route('user.tickets.index') }}">Тикеты пользователя</a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <div class="head_btn">
                    <button>Logout</button>
                </div>
            </form>

            @include('site.profile.partials.update-profile-information-form')
            @include('site.profile.partials.update-password-form')
            @include('site.profile.partials.delete-user-form')
        </div>
    </div>
</div>
@endsection
