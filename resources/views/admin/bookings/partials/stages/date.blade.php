<div class="form-group">
    <label for="date">{{ __('locallang.date')  }}</label>
    <input type="date" name="stage_dates[]"
           value="{{ old('stage_dates', $stage?->date ?? now()->format('Y-m-d')) }}"
           class="form-control" style="max-width: 200px;">
    @error('date') <div class="text-danger">{{ $message }}</div> @enderror
</div>


{{--<div class="form-group">--}}
{{--    <label for="date">{{ __('locallang.date')  }}</label>--}}

{{--    <input type="text"--}}
{{--           name="stage_dates[]"--}}
{{--           id="stage_date_{{ $stage->id }}"--}}
{{--           class="form-control date-picker"--}}
{{--           style="max-width: 200px;"--}}
{{--           value="{{ old('stage_dates', $stage?->date ?? now()->format('Y-m-d')) }}">--}}

{{--</div>--}}

{{--<input type="text"--}}
{{--       name="date"--}}
{{--       id="datepicker"--}}
{{--       class="form-control date-calendar date-picker"--}}
{{--       placeholder="дд.мм.гггг чч:мм"--}}
{{--       value="{{ $stage->date?->format('Y-m-d') }}">--}}
