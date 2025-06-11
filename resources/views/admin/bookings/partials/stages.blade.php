<div id="stage-inline-container" style="margin-top: 20px;">
    <div class="accordion" id="accordionStage">
        @foreach($stages as $stage)
            <div class="accordion-item">
                <h2 class="accordion-header" id="heading-{{ $stage->id }}">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $stage->id }}" aria-expanded="true" aria-controls="collapse-{{ $stage->id }}">
                        {{ $stage->title }}
                    </button>
                </h2>
                <div id="collapse-{{ $stage->id }}" class="accordion-collapse collapse hide" aria-labelledby="heading-{{ $stage->id }}" data-bs-parent="#accordionStage">
                    <div class="accordion-body">
                        <input type="hidden" name="existing_stage_ids[]" value="{{ $stage->id }}">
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
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<button type="button" class="btn btn-secondary" id="add-stage">{{ __('locallang.add_stage') }}</button>

@include('admin.bookings.partials.js.stage_script')
