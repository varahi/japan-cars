<div class="form-group">
    <label for="title">{{ __('locallang.title')  }}</label> *
    <input type="text" name="title" id="title" value="{{ old('title', $news->title ?? '') }}" class="form-control" required>
</div>

<div class="form-group">
    <label for="slug">{{ __('locallang.slug') }}</label> *
    <input type="text" name="slug" id="slug" value="{{ old('slug', $news->slug ?? '') }}" class="form-control slug-input" required>
</div>

<div class="form-group">
    <label for="is_hidden" class="form-check-label">{{ __('locallang.is_hidden') }}</label><br />
    <input type="hidden" name="is_hidden" value="no">
    <input type="checkbox" name="is_hidden" id="is_hidden" value="yes"
           @if(old('is_hidden', isset($news) && $news->is_hidden ? 'yes' : null) == 'yes') checked @endif class="">
</div>

<div class="form-group">
    <label for="position">{{ __('locallang.position') }}</label> *
    <input type="number" name="position" id="position" value="{{ old('position', $news->position ?? '0') }}"
           style="max-width: 100px;"
           class="form-control" required>
</div>

<div class="form-group">
    <label for="datetime">{{ __('locallang.publish_date') }}</label>
{{--    <input type="datetime-local" name="datetime"--}}
{{--           value="{{ old('datetime', $news->datetime ? $news->datetime->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}"--}}
{{--           class="form-control date-calendar">--}}

    <input type="text"
           name="datetime"
           id="datepicker"
           class="form-control date-calendar date-picker"
           placeholder="дд.мм.гггг чч:мм"
           value="{{ old('date', $news->datetime ? $news->datetime->setTimezone(config('app.timezone'))->format(config('app.datetime_format')) :
                now()->setTimezone(config('app.timezone'))->format(config('app.datetime_format'))) }}">

    @error('datetime') <div class="text-danger">{{ $message }}</div> @enderror
</div>

<div class="form-group">
    <label for="author">{{ __('locallang.author') }}</label>
    <input type="text" name="author" id="author" value="{{ old('author', $news->author ?? '') }}" class="form-control">
    @error('author') <div class="text-danger">{{ $message }}</div> @enderror
</div>

<div class="form-group">
    <label for="author_email">{{ __('locallang.email') }}</label>
    <input type="email" name="author_email" id="author_email" value="{{ old('author_email', $news->author_email ?? '') }}" class="form-control">
    @error('author_email') <div class="text-danger">{{ $message }}</div> @enderror
</div>


