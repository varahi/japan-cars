@extends('layouts.app')

@section('content')

<div class="container">
    <div class="row">
        <div class="col-md-12">
            @if (session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif

            <div class="title_block">
                <h2>{{ __('profile.user_profile') }}</h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="content_block">
                <div class="reg_block">
                    @include('site.profile.partials.update-profile-information-form')
                </div>
            </div><br />
            <div class="content_block">
                <div class="reg_block">
                    <a href="{{ route('user.tickets.index') }}">Тикеты пользователя</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="content_block">
                <div class="reg_block">
                    @include('site.profile.partials.update-password-form')
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="content_block">
                <div class="reg_block">
                    @include('site.profile.partials.delete-user-form')
                </div>
            </div>
        </div>
        <div class="col-md-12">
            <div class="content_block">
                <div class="reg_block">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <div class="head_btn">
                            <button>Logout</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
