@extends('admin.index')

@section('title', __('locallang.edit') .' '.__('locallang.news'))

@section('content_header')
    <h1>{{ __('locallang.edit') }} {{ __('locallang.news') }}</h1>
@stop

@section('content')
    <form action="{{ route('admin.news.update', $news) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="content">
            <div class="container-fluid">
                <!-- Tabs navigation -->
                @include('admin.news.partials.tabs')

                <!-- Tab Contents -->
                @include('admin.news.partials.tabs_content', ['model' => $news])
            </div>
        </div>

        <div class="button-block">
            <button type="submit" class="btn btn-primary">{{ __('locallang.update') }}</button>
            <a href="{{ route('admin.news.index') }}" class="btn btn-secondary">{{ __('locallang.cancel') }}</a>
        </div>
    </form>

    <!-- Inline добавление SEO с помощью JavaScript -->
    <div id="seo-inline-container" style="margin-top: 20px;"></div>

    <script>
        document.getElementById('add-seo').addEventListener('click', function() {
            const container = document.getElementById('seo-inline-container');

            // Создание нового инпут-поля для SEO
            const newSeoDiv = document.createElement('div');
            newSeoDiv.className = 'seo-entry';
            newSeoDiv.innerHTML = `
            <div class="form-group">
                <label>SEO заголовок</label>
                <input type="text" class="form-control" name="seo_title[]" required>
            </div>
            <div class="form-group">
                <label>OG заголовок</label>
                <input type="text" class="form-control" name="og_title[]" required>
            </div>
            <button type="button" class="btn btn-danger remove-seo">Удалить</button>
            <hr>
        `;
            container.appendChild(newSeoDiv);

            // Обработчик для удаления записи
            newSeoDiv.querySelector('.remove-seo').addEventListener('click', function() {
                container.removeChild(newSeoDiv);
            });
        });
    </script>
@stop
