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
                <th>Email получателей (через запятую)</th>
            </tr>
            </thead>
            <tbody>
            @foreach($forms as $formName => $formTitle)
                <tr>
                    <td>{{ $formTitle }}</td>
                    <td>
                    <textarea class="form-control"
                              name="emails[{{ $formName }}]"
                              rows="2">{{ $emails[$formName] ?? '' }}</textarea>
                        <small class="text-muted">Укажите email через запятую</small>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <button type="submit" class="btn btn-primary">Сохранить</button>
    </form>

    <script>
        document.querySelector('form').addEventListener('submit', function(e) {
            const emailFields = document.querySelectorAll('textarea[name^="emails["]');

            for (let field of emailFields) {
                const emails = field.value.split(',').map(email => email.trim());

                for (let email of emails) {
                    if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                        alert(`Неверный email адрес: ${email}`);
                        e.preventDefault();
                        return;
                    }
                }
            }
        });
    </script>
@endsection
