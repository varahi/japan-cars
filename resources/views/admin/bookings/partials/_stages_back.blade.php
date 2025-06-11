<div id="stage-inline-container" style="margin-top: 20px;">
    @foreach($stages as $stage)
        <input type="hidden" name="existing_stage_ids[]" value="{{ $stage->id }}">
        <div class="stage-entry">
            <div class="form-group">
                <label>{{ __('locallang.title') }}</label>
                <input type="text" class="form-control" name="stage_titles[]" value="{{ $stage->title }}" required>
                <input type="hidden" name="is_new[]" value="0"> <!-- Существующий этап -->
                <input type="hidden" class="is_deleted" name="is_deleted[]" value="0"> <!-- Для отметки удаления -->
            </div>
            <div class="form-group">
                <label>{{ __('locallang.select_stage_item') }}</label>
                <select class="form-control" name="stage_list_ids[]" required>
                    <option value="" disabled selected>{{ __('locallang.select') }}</option>
                    @foreach($stageLists as $stageList)
                        <option value="{{ $stageList->id }}" {{ $stageList->id == $stage->stage_list_id ? 'selected' : '' }}>
                            {{ $stageList->title }}
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="button" class="btn btn-danger remove-stage">{{ __('locallang.delete') }}</button>
            <hr>
        </div>
    @endforeach
</div>

<button type="button" class="btn btn-secondary" id="add-stage">{{ __('locallang.add_stage') }}</button>

<script>
    document.getElementById('add-stage').addEventListener('click', function() {
        const container = document.getElementById('stage-inline-container');
        const newStageDiv = document.createElement('div');
        newStageDiv.className = 'stage-entry';
        newStageDiv.innerHTML = `
            <div class="form-group">
                <label>{{ __('locallang.title') }}</label>
                <input type="text" class="form-control" name="stage_titles[]" required>
                <input type="hidden" name="is_new[]" value="1"> <!-- Новый этап -->
                <input type="hidden" class="is_deleted" name="is_deleted[]" value="0"> <!-- Для новых этапов -->
            </div>
            <div class="form-group">
                <label>{{ __('locallang.select_stage_item') }}</label>
                <select class="form-control" name="stage_list_ids[]" required>
                    <option value="">Выберите список этапов</option>
                    @foreach($stageLists as $stageList)
        <option value="{{ $stageList->id }}">{{ $stageList->title }}</option>
                    @endforeach
        </select>
    </div>
    <button type="button" class="btn btn-danger remove-stage">Удалить</button>
            <hr>
        `;
        container.appendChild(newStageDiv);

        // Обработчик для удаления записи
        newStageDiv.querySelector('.remove-stage').addEventListener('click', function() {
            // Установите значение is_deleted в 1 для удаления
            const hiddenInput = newStageDiv.querySelector('.is_deleted');
            if (hiddenInput) {
                hiddenInput.value = '1';
            }
            container.removeChild(newStageDiv);
        });
    });

    document.querySelectorAll('.remove-stage').forEach(button => {
        button.addEventListener('click', function() {
            const stageEntry = button.closest('.stage-entry');
            const hiddenInput = stageEntry.querySelector('.is_deleted');
            if (hiddenInput) {
                hiddenInput.value = '1'; // Устанавливаем значение для удаления
            }
            // Вместо полного удаления элемента мы просто прячем его
            stageEntry.style.display = 'none'; // Можете удалить stageEntry, если хотите
        });
    });
</script>
