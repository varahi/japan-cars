<div class="form-group">
    <label for="date">{{ __('locallang.date')  }}</label>
    <input type="date" name="stage_dates[]"
           value="{{ old('stage_dates', $stage?->date ?? now()->format('Y-m-d')) }}"
           class="form-control" style="max-width: 200px;">
    @error('date') <div class="text-danger">{{ $message }}</div> @enderror
</div>
