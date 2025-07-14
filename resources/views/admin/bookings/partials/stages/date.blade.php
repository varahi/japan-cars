<div class="form-group">
    <label for="date">{{ __('locallang.date') }}</label>
    <input type="text"
           name="stage_dates[]"
           id="datepicker_{{ $stage->id }}"
           class="form-control date-calendar date-picker"
           placeholder="дд.мм.гггг чч:мм"
           value="{{ old('stage_dates', $stage?->date ? \Carbon\Carbon::parse($stage->date)->setTimezone(config('app.timezone'))->format(config('app.datetime_format')) :
                now()->setTimezone(config('app.timezone'))->format(config('app.datetime_format'))) }}">
</div>
