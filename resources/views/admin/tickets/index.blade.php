@extends('admin.index')

@section('title', __('locallang.tickets'))

@section('content_header')
    <h1>{{ __('locallang.tickets')  }}</h1><br />
@stop

@section('content')

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-hover">
        <thead>
        <tr>
            <th>ID</th>
            <th>{{ __('locallang.date')  }}</th>
            <th>{{ __('locallang.title')  }}</th>
            <th>{{ __('locallang.author')  }}</th>
            <th>{{ __('locallang.description')  }}</th>
            <th>{{ __('locallang.priority')  }}</th>
            <th>{{ __('locallang.actions')  }}</th>
        </tr>
        </thead>
        <tbody>
        @foreach($tickets as $ticket)
            <tr @if($ticket->is_hidden) style="background-color: #dadada;" @endif>
                <td>{{ $ticket->id }}</td>
                <td>{{ $ticket->created_at->format(config('app.datetime_format')) }}</td>
                <td>{{ $ticket->title }}</td>
                <td>
                    {{ $ticket->user->name }}<br />
                    {{ $ticket->user->email }}
                </td>
                <td>{{ Str::limit($ticket->description, 150) }}</td>
                <td>
                    @include('partials.content.tickets.priority')
                </td>
                <td>
{{--                    <a href="{{ route('admin.tickets.show', $ticket) }}" class="btn btn-info btn-sm">{{ __('locallang.show')  }}</a>--}}
                    <a href="{{ route('admin.tickets.edit', ['ticket' => $ticket->id, 'status' => $ticket->status]) }}" class="btn btn-primary btn-sm">
                        {{ __('locallang.process')  }}
                    </a>
                    <form action="{{ route('admin.tickets.destroy', ['ticket' => $ticket->id, 'status' => $ticket->status]) }}" method="POST" style="display:inline-block"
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

@stop
