<div class="form-group">
    <label>{{ __('locallang.image') }}</label>
    <input type="file" class="form-control" name="stage_images[{{ $image->id }}]" value="{{ $image->image }}">
</div>

@if(isset($image->path))
    @if ($image->path)
        <img src="{{ asset('/storage/' . $image->path) }}" alt="{{ $image->title }}" class="img-thumbnail" style="max-width: 640px;">
        <div class="form-group">
            <label for="delete_image">{{ __('locallang.delete_image') }}</label><br />
            <input type="checkbox" name="delete_images[{{ $image->id }}]" id="delete_image" value="1">
        </div>
    @endif
@endif
