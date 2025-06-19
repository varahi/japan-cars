@extends('admin.index')

@section('title', __('locallang.faqs'))

@section('content_header')
    <h1>{{ __('locallang.faqs')  }}</h1><br />
    <a href="{{ route('admin.faqs.create') }}" class="btn btn-success mb-3">{{ __('locallang.add_question')  }}</a>
@stop

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>ID</th>
            <th>{{ __('locallang.question')  }}</th>
            <th>{{ __('locallang.is_hidden')  }}</th>
            <th>{{ __('locallang.position')  }}</th>
            <th>{{ __('locallang.actions')  }}</th>
        </tr>
        </thead>
        <tbody>
        @foreach($faqs as $item)
            <tr @if($item->is_hidden) style="background-color: #dadada;" @endif>
                <td>{{ $item->id }}</td>
                <td>{{ $item->question }}</td>
                 <td>{{ $item->is_hidden }}</td>
                 <td>{{ $item->position }}</td>
                <td>
                    <a href="{{ route('admin.faqs.show', $item) }}" class="btn btn-info btn-sm">{{ __('locallang.show')  }}</a>
                    <a href="{{ route('admin.faqs.edit', $item) }}" class="btn btn-primary btn-sm">{{ __('locallang.edit')  }}</a>
                    <form action="{{ route('admin.faqs.destroy', $item) }}" method="POST" style="display:inline-block"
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

