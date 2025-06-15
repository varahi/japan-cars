@extends('layouts.app')

@section('content')
    <h1>{{ __('locallang.feedback')  }}</h1>

    @if (session('success'))
        <div>{{ session('success') }}</div>
    @endif

    <form action="{{ route('contact.store') }}" method="POST">
        @csrf
        <div>
            <label for="name">{{ __('locallang.name')  }}:</label>
            <input type="text" id="name" name="name" required>
            @error('name')<div>{{ $message }}</div>@enderror
        </div>
        <div>
            <label for="email">{{ __('locallang.email')  }} ({{ __('locallang.not_required')  }}):</label>
            <input type="email" id="email" name="email">
            @error('email')<div>{{ $message }}</div>@enderror
        </div>
        <div>
            <label for="message">{{ __('locallang.message')  }}:</label>
            <textarea id="message" name="message" required></textarea>
            @error('message')<div>{{ $message }}</div>@enderror
        </div>
        <button type="submit">{{ __('locallang.to_send')  }}</button>
    </form>

@endsection
