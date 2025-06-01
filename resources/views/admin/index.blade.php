@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1>Japan Cars</h1>
@stop

@section('content')
    <p>Welcome to this beautiful admin panel.</p>
@stop

@section('css')
     <link rel="stylesheet" href="/admin/css/custom.css">
@stop

@section('js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/js/bootstrap.bundle.min.js"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.ckeditor.com/4.21.0/standard/ckeditor.js"></script>
    <script src="/admin/js/custom.js"></script>
@stop
