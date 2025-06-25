@extends('admin.index')

@section('title', 'Пользователи')

@section('content_header')
    <h1>Список пользователей</h1>
    <br />
    <a href="{{ route('admin.users.create') }}" class="btn btn-success mb-3">Создать пользователя</a>
@stop

@section('content')

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-hover">
        <thead>
        <tr>
            <th>ID</th>
            <th>{{ __('locallang.name') }}</th>
            <th>{{ __('locallang.email') }}</th>
            <th>{{ __('locallang.phone') }}</th>
            <th>{{ __('locallang.image')  }}</th>
            <th>{{ __('locallang.actions') }}</th>
        </tr>
        </thead>
        <tbody>
        @foreach($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->phone }}</td>
                <td>
                    @if(isset($user->avatar))
                        @if ($user->avatar)
                            <img src="{{ asset('/storage/' . $user->avatar) }}" alt="{{ $user->name }}" class="img-thumbnail" style="max-height: 100px;">
                        @endif
                    @endif
                </td>
                <td>
                    <a href="{{ route('admin.users.show', $user) }}" class="btn btn-info btn-sm">{{ __('locallang.show') }}</a>
                    <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-primary btn-sm">{{ __('locallang.edit') }}</a>
                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" style="display:inline-block"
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

    {{ $users->links() }}

@stop
