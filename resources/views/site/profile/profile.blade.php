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

                <div class="content_block">
                    <div class="profile_block">
                        @include('site.profile.partials.deposit')
                        <div class="info">
                            <div class="left">
                                <span>{{ $user->name }}</span>
                                <span>{{ $user->phone }}</span>
                                <span>{{ $user->email }}</span>
                            </div>
                            <div class="right">
                                @if(isset($user->avatar))
                                    @if ($user->avatar)
                                        <div class="avatar">
                                            <img src="{{ asset('/storage/' . $user->avatar) }}" alt="{{ $user->name }}">
                                        </div>
                                    @endif
                                @endif
                            </div>
                        </div>
                        @include('site.profile.partials.side_menu')
                    </div>
                    @include('site.profile.partials.logout')
                    @include('site.profile.partials.verify_email')
                    @include('site.profile.partials.orders')
                </div>
            </div>
        </div>
    </div>
@endsection
