@extends('admin.index')

@section('title', __('locallang.whatsapp'))

@section('content_header')
    <h1>{{ __('locallang.whatsapp')  }}</h1><br />
@stop

@section('content')
    <h1>Настройки WhatsApp</h1>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.settings.whatsapp.update') }}">
        @csrf

        <div class="form-group">
            <label for="whatsapp_link">Ссылка WhatsApp</label>
            <input type="url" class="form-control" id="whatsapp_link"
                   name="whatsapp_link" value="{{ old('whatsapp_link', $whatsappLink) }}"
                   placeholder="https://wa.me/79991234567" required>
            <small class="text-muted">Пример: https://wa.me/79991234567</small>
        </div>

        <button type="submit" class="btn btn-primary">Сохранить</button>
    </form>
@endsection
