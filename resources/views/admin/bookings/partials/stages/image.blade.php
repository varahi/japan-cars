<div class="form-group">
    <label>{{ __('locallang.image') }}</label>
    <input type="file" class="form-control" name="stage_images[{{ $stage->id }}]" value="{{ $stage->image }}">
</div>

@if(isset($stage->image))
    @if ($stage->image)
        <img src="{{ asset('/storage/' . $stage->image) }}" alt="{{ $stage->brand }}" class="img-thumbnail" style="max-width: 640px;">
    @endif
@endif
