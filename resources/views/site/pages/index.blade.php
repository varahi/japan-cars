{{--<x-app-layout>--}}

{{--    <h2>Last news</h2>--}}
{{--    @foreach($last_news as $news)--}}
{{--        <h3>{{ $news->title }}</h3>--}}
{{--        <div class="content">--}}
{{--            {!! $news->bodytext !!}--}}
{{--        </div>--}}
{{--    @endforeach--}}

{{--    @section('content')--}}
{{--        <p>This is additional content defined in the section.</p>--}}
{{--    @endsection--}}
{{--</x-app-layout>--}}


@extends('layouts.app')

@section('content')
    <h1>Главная Страница</h1>
    <h2>Last news</h2>
    @foreach($last_news as $news)
        <h3>{{ $news->title }}</h3>
        <div class="content">
            {!! $news->bodytext !!}
        </div>
    @endforeach
@endsection
