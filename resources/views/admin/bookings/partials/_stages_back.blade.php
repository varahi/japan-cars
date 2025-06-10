<button type="button" class="btn btn-secondary" id="add-stage">{{ __('locallang.add_stage') }}</button>
<div id="stage-inline-container" style="margin-top: 20px;"></div>
<script>
    document.getElementById('add-stage').addEventListener('click', function() {
        const container = document.getElementById('stage-inline-container');
        const newStageDiv = document.createElement('div');
        newStageDiv.className = 'stage-entry';
        newStageDiv.innerHTML = `
            <div class="form-group">
                <label>Название этапа</label>
                <input type="text" class="form-control" name="stage_titles[]" required>
            </div>
            <div class="form-group">
                <label>Выбрать из списка этапов</label>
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
        newStageDiv.querySelector('.remove-stage').addEventListener('click', function() {
            container.removeChild(newStageDiv);
        });
    });
</script>


<div id="stage-inline-container" style="margin-top: 20px;">
    <!-- Отобразим существующие этапы -->
    @foreach($stages as $stage)
        <div class="stage-entry">
            <div class="form-group">
                <label>Название этапа</label>
                <input type="text" class="form-control" name="stage_titles[]" value="{{ $stage->title }}" required>
            </div>
            <div class="form-group">
                <label>Выбрать из списка этапов</label>
                <select class="form-control" name="stage_list_ids[]" required>
                    <option value="">Выберите список этапов</option>
                    @foreach($stageLists as $stageList)
                        <option value="{{ $stageList->id }}" {{ $stageList->id == $stage->stage_list_id ? 'selected' : '' }}>
                            {{ $stageList->title }}
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="button" class="btn btn-danger remove-stage">Удалить</button>
            <hr>
        </div>
    @endforeach
</div>
