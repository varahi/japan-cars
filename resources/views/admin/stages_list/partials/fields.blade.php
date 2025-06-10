<div class="form-group">
    <label for="title">{{ __('locallang.title')  }}</label> *
    <input type="text" name="title" id="title" value="{{ old('title', $stages_list->title ?? '') }}" class="form-control" required>
</div>

<div class="form-group">
    <label for="is_hidden" class="form-check-label">{{ __('locallang.is_hidden') }}</label><br />
    <input type="hidden" name="is_hidden" value="no">
    <input type="checkbox" name="is_hidden" id="is_hidden" value="yes"
           @if(old('is_hidden', isset($stages_list) && $stages_list->is_hidden ? 'yes' : null) == 'yes') checked @endif class="">
</div>

<div class="form-group">
    <label for="position">{{ __('locallang.position') }}</label> *
    <input type="number" name="position" id="position" value="{{ old('position', $stages_list->position ?? '0') }}"
           style="max-width: 100px;"
           class="form-control" required>
</div>
