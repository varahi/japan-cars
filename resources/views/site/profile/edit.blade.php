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

                                <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                                    @csrf
                                    @method('put')

                                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" placeholder="ФИО *" required>
                                    @error('name') <div class="text-danger">{{ $message }}</div> @enderror

                                    <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" readonly>
                                    @error('email') <div class="text-danger">{{ $message }}</div> @enderror

                                    <input type="tel" name="phone" id="phone" value="{{ old('phone', $user->phone) }}" placeholder="Телефон">
                                    @error('phone') <div class="text-danger">{{ $message }}</div> @enderror

                                    <input type="text" name="city" id="city" value="{{ old('city', $user->city) }}" placeholder="Город">
                                    @error('city') <div class="text-danger">{{ $message }}</div> @enderror

                                    <input type="file" name="avatar" class="form-control">

                                    @if ($user->avatar)
                                        <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" style="max-width: 200px;">
                                        <div class="form-group">
                                            <label for="delete_avatar">{{ __('locallang.delete_image') }}</label><br />
                                            <input type="checkbox" name="delete_avatar" id="delete_avatar" value="1" style="width: 20px;">
                                        </div>
                                    @endif
                                    <button>{{ __('profile.update_profile') }}</button>
                                </form>
                                @include('site.profile.partials.verify_email')
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
