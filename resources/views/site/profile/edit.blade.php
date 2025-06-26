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
                    <h2>{{ __('profile.edit_profile') }}</h2>
                </div>

                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="reg_block" style="width: 600px;">
                                <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
                                    @csrf
                                    @method('patch')

                                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}">
                                    @error('name') <div class="text-danger">{{ $message }}</div> @enderror

                                    <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" readonly>
                                    @error('email') <div class="text-danger">{{ $message }}</div> @enderror

                                    <input type="tel" name="phone" id="phone" value="{{ old('phone', $user->phone) }}">
                                    @error('phone') <div class="text-danger">{{ $message }}</div> @enderror

                                    <input type="text" name="city" id="city" value="{{ old('city', $user->city) }}">
                                    @error('city') <div class="text-danger">{{ $message }}</div> @enderror

                                    <div>
                                        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                                            <div>
                                                <p class="text-sm mt-2 text-gray-800">
                                                    {{ __('Your email address is unverified.') }}

                                                    <button form="send-verification" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                                        {{ __('Click here to re-send the verification email.') }}
                                                    </button>
                                                </p>

                                                @if (session('status') === 'verification-link-sent')
                                                    <p class="mt-2 font-medium text-sm text-green-600">
                                                        {{ __('A new verification link has been sent to your email address.') }}
                                                    </p>
                                                @endif
                                            </div>
                                        @endif
                                    </div>

                                    <div class="flex items-center gap-4">
                                        <x-primary-button>{{ __('Save') }}</x-primary-button>

                                        @if (session('status') === 'profile-updated')
                                            <p
                                                x-data="{ show: true }"
                                                x-show="show"
                                                x-transition
                                                x-init="setTimeout(() => show = false, 2000)"
                                                class="text-sm text-gray-600"
                                            >{{ __('Saved.') }}</p>
                                        @endif
                                    </div>
                                </form>
                            </div>



                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
