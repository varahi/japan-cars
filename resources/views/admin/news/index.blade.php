@extends('admin.index')

@section('title', __('locallang.news'))

@section('content_header')
    <h1>{{ __('locallang.news')  }}</h1><br />
    <a href="{{ route('admin.news.create') }}" class="btn btn-success mb-3">{{ __('locallang.add_news')  }}</a>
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
            <th>{{ __('locallang.is_hidden')  }}</th>
            <th>{{ __('locallang.position')  }}</th>
            <th>{{ __('locallang.actions')  }}</th>
        </tr>
    </thead>
    <tbody>
        @foreach($news as $item)
            <tr @if($item->is_hidden) style="background-color: #dadada;" @endif>
            <td>{{ $item->id }}</td>
            <td>{{ $item->datetime->format(config('app.datetime_format')) }}</td>
            <td>{{ $item->title }}</td>
            <td>{{ $item->author }}</td>
            <td>{{ $item->is_hidden }}</td>
            <td>{{ $item->position }}</td>
            <td>
                <a href="{{ route('admin.news.show', $item) }}" class="btn btn-info btn-sm">{{ __('locallang.show')  }}</a>
                <a href="{{ route('admin.news.edit', $item) }}" class="btn btn-primary btn-sm">{{ __('locallang.edit')  }}</a>
{{--                <form action="{{ route('admin.news.destroy', $item) }}" method="POST" style="display:inline-block"--}}
{{--                      onsubmit="return confirm('Удалить новость?');">--}}
{{--                    @csrf--}}
{{--                    @method('DELETE')--}}
{{--                    <button type="submit" class="btn btn-danger btn-sm">{{ __('locallang.delete') }}</button>--}}
{{--                </form>--}}

                <form action="{{ route('admin.news.destroy', $item) }}" method="POST" style="display:inline-block"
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

{{ $news->links() }}

@stop
