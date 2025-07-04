<div class="form-group">
    <label for="title">{{ __('locallang.title')  }}</label>
    <input type="text" name="image_titles[]" value="{{ old('image_titles', $image?->title ?? '') }}" class="form-control">
    @error('title') <div class="text-danger">{{ $message }}</div> @enderror
</div>
