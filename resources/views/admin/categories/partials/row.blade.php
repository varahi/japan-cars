<tr>
    <td>{{ $category->id }}</td>
    <td style="padding-left: {{ $level * 20 }}px;">
        {{ $category->title }}
    </td>
    <td>
        {{ $category->parent ? $category->parent->title : '-' }}
    </td>
    <td>
        <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-warning">Редактировать</a>
        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button class="btn btn-sm btn-danger" onclick="return confirm('Удалить?')">Удалить</button>
        </form>
    </td>
</tr>
<!-- Рекурсия для дочерних -->
@foreach($category->children as $child)
    @include('admin.categories.partials.row', ['category' => $child, 'level' => $level + 1])
@endforeach
