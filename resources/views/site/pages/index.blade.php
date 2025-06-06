@extends('layouts.app')

@section('content')
    <h1>Главная Страница</h1>

    @if($site_pages->isEmpty())
        <p>Нет доступных страниц.</p>
    @else
        <div class="pages-list">
            @foreach($site_pages as $page)
                <div class="page" id="{{ $page->slug }}">
                    <h2>{{ $page->title }}</h2>
                    <p>{{ Str::limit($page->content, 150) }}</p>
{{--                    <a href="{{ route('pages.show', $page->slug) }}">Читать далее</a>
<!-- Предположение, что у вас есть маршрут для показа страницы -->--}}
                </div>
            @endforeach
        </div>
    @endif
@endsection
