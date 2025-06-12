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
