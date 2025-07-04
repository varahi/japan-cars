<div class="form-group">
    <label>{{ __('locallang.image') }}</label>
    <input type="file" class="form-control" name="car_images[{{ $image->id }}]" value="{{ $image->image }}">
</div>

@if(isset($image->path))
    @if ($image->path)
        <img src="{{ asset('/storage/' . $image->path) }}" alt="{{ $image->title }}" class="img-thumbnail" style="max-width: 640px;">
    @endif
@endif
