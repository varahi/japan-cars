<div class="form-group">
    <label for="question">{{ __('locallang.question')  }}</label> *
    <input type="text" name="question" id="question" value="{{ old('question', $faq->question ?? '') }}" class="form-control" required>
</div>

<div class="form-group">
    <label for="answer">{{ __('locallang.answer') }}</label> *
    <textarea id="answer" name="answer" class="form-control" rows="10" required>{{ old('answer', $faq->answer ?? '') }}</textarea>
    @error('answer') <div class="text-danger">{{ $message }}</div> @enderror
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        CKEDITOR.replace('answer'); // 'answer' — id textarea
    });
</script>
<div class="form-group">
    <label for="is_hidden" class="form-check-label">{{ __('locallang.is_hidden') }}</label><br />
    <input type="hidden" name="is_hidden" value="no">
    <input type="checkbox" name="is_hidden" id="is_hidden" value="yes"
           @if(old('is_hidden', isset($faq) && $faq->is_hidden ? 'yes' : null) == 'yes') checked @endif class="">
</div>

<div class="form-group">
    <label for="position">{{ __('locallang.position') }}</label> *
    <input type="number" name="position" id="position" value="{{ old('position', $faq->position ?? '0') }}"
           style="max-width: 100px;"
           class="form-control" required>
</div>
