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
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link active" id="main-data-tab" data-bs-toggle="tab" href="#main-data"
                           role="tab" aria-controls="main-data" aria-selected="true">{{ __('locallang.main_data') }}
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="seo-tab" data-bs-toggle="tab" href="#seo"
                           role="tab" aria-controls="seo" aria-selected="false">{{ __('locallang.seo') }}
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="categories-tab" data-bs-toggle="tab" href="#categories"
                           role="tab" aria-controls="categories" aria-selected="false">{{ __('locallang.categories') }}</a>
                    </li>
                </ul>

                <!-- Tab Contents -->
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="main-data" role="tabpanel" aria-labelledby="main-data-tab">
                        @include('admin.news.partials.fields')
                    </div>

                    <div class="tab-pane fade" id="seo" role="tabpanel" aria-labelledby="seo-tab">
                        @include('admin.news.partials.seo')
                        <button type="button" class="btn btn-secondary" id="add-seo">Добавить SEO</button>
                    </div>

                    <div class="tab-pane fade" id="categories" role="tabpanel" aria-labelledby="categories-tab">
                        @include('admin.news.partials.categories')
                    </div>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">{{ __('locallang.update') }}</button>
        <a href="{{ route('admin.news.index') }}" class="btn btn-secondary">{{ __('locallang.cancel') }}</a>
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
