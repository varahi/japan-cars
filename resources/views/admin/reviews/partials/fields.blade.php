<div class="form-group">
    <label for="author">{{ __('locallang.author')  }}</label> *
    <input type="text" name="author" id="author" value="{{ old('author', $review->author ?? '') }}" class="form-control" required>
</div>

{{--<div class="form-group">--}}
{{--    <label for="slug">{{ __('locallang.slug') }}</label> *--}}
{{--    <input type="text" name="slug" id="slug" value="{{ old('slug', $review->slug ?? '') }}" class="form-control" required>--}}
{{--</div>--}}

<div class="form-group">
    <label for="date">{{ __('locallang.date') }}</label>
    <input type="date" name="date" value="{{ old('date', $review ? \Carbon\Carbon::parse($review->date)->format(config('app.date_format')) : '') }}"
           class="form-control date-calendar">
    @error('date') <div class="text-danger">{{ $message }}</div> @enderror
</div>

<div class="form-group">
    <label for="is_hidden" class="form-check-label">{{ __('locallang.is_hidden') }}</label><br />
    <input type="hidden" name="is_hidden" value="no">
    <input type="checkbox" name="is_hidden" id="is_hidden" value="yes"
           @if(old('is_hidden', isset($review) && $review->is_hidden ? 'yes' : null) == 'yes') checked @endif class="">
</div>

<div class="form-group">
    {{--    <label for="position">{{ __('locallang.position') }}</label> *--}}
    <input type="hidden" name="position" id="position" value="0"
           style="max-width: 100px;"
           class="form-control" required>
</div>

<div class="form-group">
    <label for="city">{{ __('locallang.city')  }}</label> *
    <input type="text" name="city" id="city" value="{{ old('city', $review->city ?? '') }}" class="form-control" required>
</div>

<div class="form-group">
    <label for="car">{{ __('locallang.car')  }}</label> *
    <input type="text" name="car" id="car" value="{{ old('car', $review->car ?? '') }}" class="form-control" required>
</div>

<div class="form-group">
    <label for="description">{{ __('locallang.description')  }}</label>
    <textarea id="description" name="description" class="form-control" rows="10">{{ old('description', $review->description ?? '') }}</textarea>
    @error('description') <div class="text-danger">{{ $message }}</div> @enderror
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        CKEDITOR.replace('description'); // 'description' — id textarea
    });
</script>

<div class="form-group">
    <label for="image">{{ __('locallang.image') }}</label>
    <input type="file" name="image" class="form-control">
</div>

@if(isset($review->image))
    @if ($review->image)
        <img src="{{ asset('/storage/' . $review->image) }}" alt="{{ $review->car }}" class="img-thumbnail" style="max-width: 640px;">
        <div class="form-group">
            <label for="delete_image">{{ __('locallang.delete_image') }}</label><br />
            <input type="checkbox" name="delete_image" id="delete_image" value="1">
        </div>
    @endif
@endif
