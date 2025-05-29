@extends('adminlte::page')

@section('title', 'Добавить новость')

@section('content_header')
    <h1>Добавить новость</h1>
@stop

@section('content')
    <form action="{{ route('admin.news.store') }}" method="POST">
        @csrf

        @include('admin.news.partials.fields', ['news' => null])

        <button type="submit" class="btn btn-primary">Создать</button>
        <a href="{{ route('admin.news.index') }}" class="btn btn-secondary">Отмена</a>
    </form>

    <script>
        function transliterate(text) {
            const ru = {
                'а':'a','б':'b','в':'v','г':'g','д':'d','е':'e','ё':'e','ж':'zh','з':'z','и':'i','й':'y',
                'к':'k','л':'l','м':'m','н':'n','о':'o','п':'p','р':'r','с':'s','т':'t','у':'u','ф':'f',
                'х':'h','ц':'c','ч':'ch','ш':'sh','щ':'shch','ъ':'','ы':'y','ь':'','э':'e','ю':'yu','я':'ya'
            };
            return text.toLowerCase().split('').map(function (char) {
                return ru[char] || char;
            }).join('');
        }

        function slugify(text) {
            text = transliterate(text);
            return text.toString().toLowerCase()
                .replace(/\s+/g, '-')           // заменяем пробелы на дефисы
                .replace(/[^\w\-]+/g, '')       // удаляем недопустимые символы
                .replace(/\-\-+/g, '-')         // удаляем повторяющиеся дефисы
                .replace(/^-+/, '')             // убираем дефисы спереди
                .replace(/-+$/, '');            // убираем дефисы сзади
        }

        document.getElementById('title').addEventListener('input', function () {
            const slugInput = document.getElementById('slug');

            if (!slugInput.dataset.manualEdit || slugInput.value === '' ) {
                slugInput.value = slugify(this.value);
                slugInput.dataset.manualEdit = false;
            }
        });

        document.getElementById('slug').addEventListener('input', function () {
            this.dataset.manualEdit = true;
        });
    </script>
@stop
