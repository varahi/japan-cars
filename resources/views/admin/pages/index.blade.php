@extends('admin.index')

@section('title', __('locallang.pages'))

@section('content_header')
    <h1>{{ __('locallang.pages')  }}</h1><br />
    <a href="{{ route('admin.pages.create') }}" class="btn btn-success mb-3">{{ __('locallang.add_page')  }}</a>
@stop

@section('content')

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-hover">
        <thead>
        <tr>
            <th>ID</th>
{{--            <th>{{ __('locallang.date')  }}</th>--}}
            <th>{{ __('locallang.title')  }}</th>
            <th>{{ __('locallang.slug')  }}</th>
            <th>{{ __('locallang.teaser')  }}</th>
            <th>{{ __('locallang.is_hidden')  }}</th>
{{--            <th>{{ __('locallang.position')  }}</th>--}}
            <th>{{ __('locallang.actions')  }}</th>
        </tr>
        </thead>
        <tbody>
        @foreach($pages as $item)
            <tr @if($item->is_hidden) style="background-color: #dadada;" @endif>
                <td>{{ $item->id }}</td>
{{--                <td>{{ $item->datetime->format('d.m.Y H:i') }}</td>--}}
                <td>{{ $item->title }}</td>
                <td>{{ $item->slug }}</td>
                <td>{{ Str::limit($item->teaser, 50, '...') }}</td>
                <td>{{ $item->is_hidden }}</td>
{{--                <td>{{ $item->position }}</td>--}}
                <td>
                    <a href="{{ route('admin.pages.show', $item) }}" class="btn btn-info btn-sm">{{ __('locallang.show')  }}</a>
                    <a href="{{ route('admin.pages.edit', $item) }}" class="btn btn-primary btn-sm">{{ __('locallang.edit')  }}</a>
                    <form action="{{ route('admin.pages.destroy', $item) }}" method="POST" style="display:inline-block"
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

    {{ $pages->links() }}

@stop
