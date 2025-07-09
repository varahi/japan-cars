{{--<div class="form-group">--}}
{{--    <label for="brand">{{ __('locallang.title')  }}</label> *--}}
{{--    <input type="text" name="title" id="title" value="{{ old('title', $car->title ?? '') }}" class="form-control" required>--}}
{{--</div>--}}

<div class="form-group">
    <label for="brand">{{ __('locallang.brand')  }}</label> *
    <input type="text" name="brand" id="brand" value="{{ old('brand', $car->brand ?? '') }}" class="form-control" required>
</div>

<div class="form-group">
    <label for="model">{{ __('locallang.model')  }}</label> *
    <input type="text" name="model" id="model" value="{{ old('model', $car->model ?? '') }}" class="form-control" required>
</div>

{{--<div class="form-group">--}}
{{--    <label for="slug">{{ __('locallang.slug')  }}</label> *--}}
{{--    <input type="text" name="slug" id="slug" value="{{ old('slug', $car->slug ?? '') }}" class="form-control slug-input" required>--}}
{{--</div>--}}

{{--<div class="form-group">--}}
{{--    <label for="is_hidden" class="form-check-label">{{ __('locallang.is_hidden') }}</label><br />--}}
{{--    <input type="hidden" name="is_hidden" value="no">--}}
{{--    <input type="checkbox" name="is_hidden" id="is_hidden" value="yes"--}}
{{--           @if(old('is_hidden', isset($car) && $car->is_hidden ? 'yes' : null) == 'yes') checked @endif class="">--}}
{{--</div>--}}

<div class="form-group">
    <label for="position">{{ __('locallang.position') }}</label> *
    <input type="number" name="position" id="position" value="{{ old('position', $car->position ?? '0') }}"
           style="max-width: 100px;"
           class="form-control" required>
</div>

<div class="form-group">
    <label for="description">{{ __('locallang.description')  }}</label>
    <textarea id="description" name="description" class="form-control" rows="10">{{ old('description', $car->description ?? '') }}</textarea>
    @error('description') <div class="text-danger">{{ $message }}</div> @enderror
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        CKEDITOR.replace('description', {
            filebrowserUploadUrl: "{{ route('ckeditor.upload', ['_token' => csrf_token()]) }}",
            filebrowserUploadMethod: 'form'
        });
    });
</script>

<div class="form-group">
    <label for="image">{{ __('locallang.image') }}</label>
    <input type="file" name="image" class="form-control">
</div>

@if(isset($car->image))
    @if ($car->image)
        <img src="{{ asset('/storage/' . $car->image) }}" alt="{{ $car->brand }}" class="img-thumbnail" style="max-width: 640px;">
        <div class="form-group">
            <label for="delete_image">{{ __('locallang.delete_image') }}</label><br />
            <input type="checkbox" name="delete_image" id="delete_image" value="1">
        </div>
    @endif
@endif




