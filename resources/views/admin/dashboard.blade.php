@extends('adminlte::master')

@section('adminlte_css')
    @parent
    <!-- Add custom CSS here if needed -->
@stop

@section('body')
    <div class="content-wrapper">
        <section class="content-header">
            <h1>Dashboard</h1>
        </section>
        <section class="content">
            <p>Welcome to the admin dashboard!</p>
        </section>
    </div>
@stop

@section('adminlte_js')
    @parent
    <!-- Add custom JS here if needed -->
@stop
