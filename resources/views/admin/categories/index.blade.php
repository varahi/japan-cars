@extends('adminlte::page')

@section('content')
    <h1>Категории</h1><br />
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary mb-3">Создать категорию</a>

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>Название</th>
            <th>Родитель</th>
            <th>Действия</th>
        </tr>
        </thead>
        <tbody>
        @foreach($categories as $category)
            @include('admin.categories.partials.row', ['category' => $category, 'level' => 0])
        @endforeach
        </tbody>
    </table>
@endsection
