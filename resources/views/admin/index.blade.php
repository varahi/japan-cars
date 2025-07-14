@extends('adminlte::page')

@section('title', 'Dashboard')

@section('head')
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
@stop

@section('content_header')
    <h1>Народный автомобиль.</h1>
@stop

@section('content')
    <p>Панель управления.</p>
@stop

{{--@section('css')--}}
{{--    @vite(['resources/css/admin.css'])--}}
{{--@stop--}}

{{--@section('js')--}}
{{--    @vite(['resources/js/admin.js'])--}}
{{--    <script src="/admin/js/custom.js"></script>--}}
{{--@stop--}}

@section('css')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous" >
    <link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css" type="text/css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="/admin/css/custom.css">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/dropzone@5/dist/min/dropzone.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/ru.js"></script>
@stop

@section('js')
{{--    <script src="https://cdn.ckeditor.com/4.21.0/standard/ckeditor.js"></script>--}}
{{--    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.4.8"></script>--}}
    <script src="{{ asset('admin/ckeditor/ckeditor.js') }}"></script>
    <script src="{{ asset('admin/js/sweetalert2_11.4.8.8.js') }}"></script>
    <script src="/admin/js/custom.js"></script>
@stop


