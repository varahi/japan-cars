<div class="form-group">
    <label for="teaser">{{ __('locallang.teaser') }}</label>
    <textarea name="teaser" id="teaser" class="form-control">{{ old('teaser', $page->teaser ?? '') }}</textarea>
    @error('teaser') <div class="text-danger">{{ $message }}</div> @enderror
</div>

<div class="form-group">
    <label for="bodytext">{{ __('locallang.bodytext') }}</label>
    <textarea id="bodytext" name="bodytext" class="form-control" rows="10">{{ old('bodytext', $page->bodytext ?? '') }}</textarea>
    @error('bodytext') <div class="text-danger">{{ $message }}</div> @enderror
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        CKEDITOR.replace('bodytext', {
            filebrowserUploadUrl: "{{ route('ckeditor.upload', ['_token' => csrf_token()]) }}",
            filebrowserUploadMethod: 'form'
        });
    });
</script>

<div class="form-group">
    <label for="html">{{ __('locallang.html') }}</label>
    <textarea id="html" name="html" class="form-control" rows="10">{{ old('html', $page->html ?? '') }}</textarea>
    @error('html') <div class="text-danger">{{ $message }}</div> @enderror
</div>

<div class="form-group">
    <label for="image">{{ __('locallang.image') }}</label>
    <input type="file" name="image" class="form-control">
</div>

@if(isset($page->image))
    @if ($page->image)
        <img src="{{ $page->image_url }}" alt="{{ $page->name }}" class="img-thumbnail" style="max-width: 640px;">
        <div class="form-group">
            <label for="delete_image">{{ __('locallang.delete_image') }}</label><br />
            <input type="checkbox" name="delete_image" id="delete_image" value="1">
        </div>
    @endif
@endif
