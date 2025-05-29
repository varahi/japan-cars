@extends('adminlte::page')

@section('title', 'Добавить новость')

@section('content_header')
    <h1>Добавить новость</h1>
@stop

@section('content')
    <form action="{{ route('admin.news.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="title">Заголовок</label>
            <input type="text" name="title" id="title" value="{{ old('title') }}" class="form-control">
            @error('title') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="slug">Слаг</label>
            <input type="text" name="slug" id="slug" value="{{ old('slug') }}" class="form-control">
            @error('slug') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="datetime">Дата и время публикации</label>
            <input type="datetime-local" name="datetime" id="datetime" value="{{ old('datetime') }}" class="form-control">
            @error('datetime') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="author">Автор</label>
            <input type="text" name="author" id="author" value="{{ old('author') }}" class="form-control">
            @error('author') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="author_email">Email автора</label>
            <input type="email" name="author_email" id="author_email" value="{{ old('author_email') }}" class="form-control">
            @error('author_email') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="teaser">Тизер</label>
            <textarea name="teaser" id="teaser" class="form-control">{{ old('teaser') }}</textarea>
            @error('teaser') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="bodytext">Основной текст</label>
            <textarea name="bodytext" id="bodytext" class="form-control" rows="5">{{ old('bodytext') }}</textarea>
            @error('bodytext') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        {{-- SEO и OpenGraph --}}
        <h5>SEO и OpenGraph</h5>

        <div class="form-group">
            <label for="seo_title">SEO заголовок</label>
            <input type="text" name="seo_title" id="seo_title" value="{{ old('seo_title') }}" class="form-control">
        </div>

        <div class="form-group">
            <label for="og_title">OG заголовок</label>
            <input type="text" name="og_title" id="og_title" value="{{ old('og_title') }}" class="form-control">
        </div>

        <div class="form-group">
            <label for="og_description">OG описание</label>
            <textarea name="og_description" id="og_description" class="form-control">{{ old('og_description') }}</textarea>
        </div>

        <div class="form-group">
            <label for="og_type">OG тип</label>
            <input type="text" name="og_type" id="og_type" value="{{ old('og_type') }}" class="form-control">
        </div>

        <div class="form-group">
            <label for="og_url">OG URL</label>
            <input type="url" name="og_url" id="og_url" value="{{ old('og_url') }}" class="form-control">
        </div>

        <div class="form-group">
            <label for="og_image">OG изображение (URL)</label>
            <input type="text" name="og_image" id="og_image" value="{{ old('og_image') }}" class="form-control">
        </div>

        <div class="form-group">
            <label for="image">Основное изображение (URL)</label>
            <input type="text" name="image" id="image" value="{{ old('image') }}" class="form-control">
        </div>

        {{-- Категории --}}
        <div class="form-group">
            <label for="categories">Категории</label>
            <select name="categories[]" id="categories" class="form-control" multiple>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @if(in_array($cat->id, old('categories', []))) selected @endif>
                        {{ $cat->title }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Создать</button>
        <a href="{{ route('admin.news.index') }}" class="btn btn-secondary">Отмена</a>
    </form>
@stop
