@extends('adminlte::page')

@section('content')
    <h1>{{ isset($category) ? 'Редактировать' : 'Создать' }} категорию</h1>

    <form method="POST" action="{{ isset($category) ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
        @csrf
        @if(isset($category))
            @method('PUT')
        @endif

        <div class="form-group">
            <label>Название</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $category->title ?? '') }}" required>
        </div>

        <div class="form-group">
            <label>Slug</label>
            <input type="text" name="slug" class="form-control" value="{{ old('slug', $category->slug ?? '') }}" required>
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
