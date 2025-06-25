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
                <div class="content_block">

{{--                    <div class="container">--}}
{{--                        <div class="row">--}}
{{--                            <div class="col-md-12">--}}
{{--                                @include('site.profile.partials.logout')--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}

                    <div class="container">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="reg_block" style="width: 600px;">
                                    <form action="{{ route('profile.update', $user) }}" method="POST" enctype="multipart/form-data" >
                                        @csrf
                                        @method('patch')

                                        <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}">
                                        @error('name') <div class="text-danger">{{ $message }}</div> @enderror

                                        <input type="email" id="email" value="{{ $user->email }}"readonly>
                                        <input type="tel" id="phone" name="phone" value="{{ $user->phone }}">
{{--                                        <input type="text" id="city" name="city" value="{{ $user->city }}">--}}

{{--                                        @if ($user->avatar)--}}
{{--                                            <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" style="max-width: 200px;">--}}
{{--                                            <div class="form-group">--}}
{{--                                                <label for="delete_avatar">{{ __('locallang.delete_image') }}</label><br />--}}
{{--                                                <input type="checkbox" name="delete_avatar" id="delete_avatar" value="1" style="width: 20px;">--}}
{{--                                            </div>--}}
{{--                                        @endif--}}

                                        <button>{{ __('profile.save') }}</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </div>
    </div>
@endsection
