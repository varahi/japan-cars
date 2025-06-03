<div class="form-group">
    <label for="brand">{{ __('locallang.title')  }}</label> *
    <input type="text" name="title" id="title" value="{{ old('title', $car->title ?? '') }}" class="form-control" required>
</div>

<div class="form-group">
    <label for="brand">{{ __('locallang.brand')  }}</label> *
    <input type="text" name="brand" id="brand" value="{{ old('brand', $car->brand ?? '') }}" class="form-control" required>
</div>

<div class="form-group">
    <label for="model">{{ __('locallang.model')  }}</label> *
    <input type="text" name="model" id="model" value="{{ old('model', $car->model ?? '') }}" class="form-control" required>
</div>

<div class="form-group">
    <label for="slug">{{ __('locallang.slug')  }}</label> *
    <input type="text" name="slug" id="slug" value="{{ old('slug', $car->slug ?? '') }}" class="form-control" required>
</div>

<div class="form-group">
    <label for="description">{{ __('locallang.description')  }}</label>
    <textarea id="description" name="description" class="form-control" rows="10">{{ old('description', $car->description ?? '') }}</textarea>
    @error('description') <div class="text-danger">{{ $message }}</div> @enderror
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        CKEDITOR.replace('description'); // 'description' — id textarea
    });
</script>

<div class="form-group">
    <label for="image">{{ __('locallang.image') }}</label>
    <input type="file" name="image" class="form-control">
</div>

@if(isset($car->image))
    @if ($car->image)
        <img src="{{ asset('/storage/' . $car->image) }}" alt="{{ $car->brand }}" class="img-thumbnail" style="max-width: 640px;">
    @endif
@endif




