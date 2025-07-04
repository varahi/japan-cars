<div class="form-group">
    <label>{{ __('locallang.image') }}</label>
    <input type="file" class="form-control" name="image_paths[{{ $image->id }}]" value="{{ $image->path }}">
</div>
@if(isset($image->path))
    @if ($image->path)
        <img src="{{ asset('/storage/' . $image->path) }}" alt="{{ $image->title }}" class="img-thumbnail" style="max-width: 640px;">
    @endif
@endif
