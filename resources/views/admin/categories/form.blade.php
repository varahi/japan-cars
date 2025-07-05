@extends('admin.index')

@section('title', __('locallang.create') .' '.__('locallang.category'))

@section('content_header')
{{--    <h1>{{ __('locallang.create') }} {{ __('locallang.category') }}</h1>--}}
    <h1>{{ isset($category) ? 'Редактировать' : 'Создать' }} категорию</h1>
@stop

@section('content')
    <form method="POST" action="{{ isset($category) ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
        @csrf
        @if(isset($category))
            @method('PUT')
        @endif

        <div class="form-group">
            <label>Название</label>
            <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $category->title ?? '') }}" required>
        </div>

        <div class="form-group">
            <label>Slug</label>
            <input type="text" name="slug" id="slug" class="form-control slug-input" value="{{ old('slug', $category->slug ?? '') }}" required>
        </div>

        <div class="form-group">
            <label>Родительская категория</label>
            <select name="parent_id" class="form-control">
                <option value="">-- Нет --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ (old('parent_id', $category->parent_id ?? '') == $cat->id) ? 'selected' : '' }}>
                        {{ $cat->title }}
                    </option>
                @endforeach
            </select>
        </div>

        <button class="btn btn-success" type="submit">Сохранить</button>
    </form>
@endsection
