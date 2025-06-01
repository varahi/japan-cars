<div class="form-group">
    <label for="brand">Брэнд</label>
    <input type="text" name="brand" id="brand" value="{{ old('brand', $car->brand ?? '') }}" class="form-control">
</div>

<div class="form-group">
    <label for="model">Модель</label>
    <input type="text" name="model" id="model" value="{{ old('model', $car->model ?? '') }}" class="form-control">
</div>

<div class="form-group">
    <label for="slug">Slug</label>
    <input type="text" name="slug" id="slug" value="{{ old('slug', $car->slug ?? '') }}" class="form-control">
</div>

<div class="form-group">
    <label for="description">Описание</label>
    <textarea id="description" name="description" class="form-control" rows="10">{{ old('description', $car->description ?? '') }}</textarea>
    @error('description') <div class="text-danger">{{ $message }}</div> @enderror
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        CKEDITOR.replace('description'); // 'description' — id textarea
    });
</script>
