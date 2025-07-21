@extends('admin.index')

@section('title', __('locallang.form_emails'))

@section('content_header')
    <h1>{{ __('locallang.form_emails')  }}</h1><br />
@stop

@section('content')
    <h1>Управление email для форм</h1>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.form-emails.update') }}">
        @csrf

        <table class="table">
            <thead>
            <tr>
                <th>Форма</th>
                <th>Email получателя</th>
            </tr>
            </thead>
            <tbody>
            @foreach($forms as $formName => $formTitle)
                <tr>
                    <td>{{ $formTitle }}</td>
                    <td>
                        <input type="email" class="form-control"
                               name="emails[{{ $formName }}]"
                               value="{{ $emails[$formName] ?? '' }}">
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <button type="submit" class="btn btn-primary">Сохранить</button>
    </form>
@endsection
