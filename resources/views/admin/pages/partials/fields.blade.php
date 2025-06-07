<div class="form-group">
    <label for="title">{{ __('locallang.title')  }}</label> *
    <input type="text" name="title" id="title" value="{{ old('title', $page->title ?? '') }}" class="form-control" required>
</div>

<div class="form-group">
    <label for="slug">{{ __('locallang.slug') }}</label> *
    <input type="text" name="slug" id="slug" value="{{ old('slug', $page->slug ?? '') }}" class="form-control" required>
</div>

<div class="form-group">
    <label for="is_hidden" class="form-check-label">{{ __('locallang.is_hidden') }}</label><br />
    <input type="hidden" name="is_hidden" value="no">
    <input type="checkbox" name="is_hidden" id="is_hidden" value="yes"
           @if(old('is_hidden', isset($page) && $page->is_hidden ? 'yes' : null) == 'yes') checked @endif class="">
</div>

<div class="form-group">
    <label for="position">{{ __('locallang.position') }}</label> *
    <input type="number" name="position" id="position" value="{{ old('position', $page->position ?? '') }}"
           style="max-width: 100px;"
           class="form-control" required>
</div>

<div class="form-group">
    <label for="datetime">{{ __('locallang.publish_date') }}</label>
    {{--    <input type="datetime-local" name="datetime" id="datetime"--}}
    {{--           value="{{ old('datetime', $page->datetime ? $page->datetime->format('Y-m-d\TH:i') : '') }}" class="form-control">--}}

    <input type="datetime-local" name="datetime" value="{{ old('datetime', $page?->datetime ?? '') }}" class="form-control">
    @error('datetime') <div class="text-danger">{{ $message }}</div> @enderror
</div>

<div class="form-group">
    <label for="author">{{ __('locallang.author') }}</label>
    <input type="text" name="author" id="author" value="{{ old('author', $page->author ?? '') }}" class="form-control">
    @error('author') <div class="text-danger">{{ $message }}</div> @enderror
</div>

<div class="form-group">
    <label for="author_email">{{ __('locallang.email') }}</label>
    <input type="email" name="author_email" id="author_email" value="{{ old('author_email', $page->author_email ?? '') }}" class="form-control">
    @error('author_email') <div class="text-danger">{{ $message }}</div> @enderror
</div>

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
        CKEDITOR.replace('bodytext'); // 'bodytext' — id textarea
    });
</script>

<div class="form-group">
    <label for="image">{{ __('locallang.image') }}</label>
    <input type="file" name="image" class="form-control">
</div>

@if(isset($page->image))
    @if ($page->image)
        <img src="{{ $page->image_url }}" alt="{{ $page->name }}" class="img-thumbnail" style="max-width: 640px;">
    @endif
@endif
