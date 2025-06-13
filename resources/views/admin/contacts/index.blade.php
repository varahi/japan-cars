@extends('admin.index')

@section('title', __('locallang.contacts'))

@section('content_header')
    <h1>{{ __('locallang.contacts')  }}</h1><br />
@stop

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>{{ __('locallang.id')  }}</th>
            <th>{{ __('locallang.name')  }}</th>
            <th>{{ __('locallang.email')  }}</th>
            <th>{{ __('locallang.message')  }}</th>
            <th>{{ __('locallang.date')  }}</th>
            <th>{{ __('locallang.actions')  }}</th>
        </tr>
        </thead>
        <tbody>
        @foreach($contacts as $contact)
            <tr>
                <td>{{ $contact->id }}</td>
                <td>{{ $contact->name }}</td>
                <td>{{ $contact->email }}</td>
                <td>{{ $contact->message }}</td>
                <td>{{ $contact->created_at }}</td>
                <td>
                    <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" style="display:inline-block"
                          onsubmit="confirmDelete(this);">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">{{ __('locallang.delete') }}</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
