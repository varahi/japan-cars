<div class="form-group">
    <label for="title">{{ __('locallang.title')  }}</label> *
    <input type="text" name="title" id="title" value="{{ old('title', $city->title ?? '') }}" class="form-control" required>
</div>

<div class="form-group">
    <label for="slug">{{ __('locallang.slug') }}</label> *
    <input type="text" name="slug" id="slug" value="{{ old('slug', $city->slug ?? '') }}" class="form-control slug-input" required>
</div>

<div class="form-group">
    <label for="is_hidden" class="form-check-label">{{ __('locallang.is_hidden') }}</label><br />
    <input type="hidden" name="is_hidden" value="no">
    <input type="checkbox" name="is_hidden" id="is_hidden" value="yes"
           @if(old('is_hidden', isset($city) && $city->is_hidden ? 'yes' : null) == 'yes') checked @endif class="">
</div>

<div class="form-group">
{{--    <label for="position">{{ __('locallang.position') }}</label> *--}}
    <input type="hidden" name="position" id="position" value="0"
           style="max-width: 100px;"
           class="form-control" required>
</div>
