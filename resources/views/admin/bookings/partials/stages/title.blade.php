<div class="form-group">
    <label>{{ __('locallang.title') }}</label>
    <input type="text" class="form-control" name="stage_titles[]" value="{{ $stage->title }}" required>
    <input type="hidden" name="is_new[]" value="0"> <!-- Существующий этап -->
    <input type="hidden" class="is_deleted" name="is_deleted[]" value="0"> <!-- Для отметки удаления -->
</div>
