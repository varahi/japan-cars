<script>
    // Обработчик для кнопок удаления на существующих этапах
    document.querySelectorAll('.remove-stage').forEach(button => {
        button.addEventListener('click', function() {
            const stageEntry = button.closest('.accordion-item');
            const hiddenInput = stageEntry.querySelector('.is_deleted'); // Находим скрытое поле
            if (hiddenInput) {
                hiddenInput.value = '1'; // Устанавливаем значение для отметки о удалении
            }
            // Скрываем аккордеон элемент
            stageEntry.style.display = 'none'; // Если хотите просто скрыть
            // stageEntry.remove(); // Или используете, чтобы полностью удалить из DOM
        });
    });

    document.getElementById('add-stage').addEventListener('click', function() {
        const container = document.getElementById('stage-inline-container');
        const newStageDiv = document.createElement('div');
        const newId = Date.now(); // Используем уникальный идентификатор для новых этапов
        newStageDiv.innerHTML = `
            <div class="accordion-item">
                <h2 class="accordion-header" id="heading-${newId}">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-${newId}" aria-expanded="true" aria-controls="collapse-${newId}">
                        Новый этап
                    </button>
                </h2>
                <div id="collapse-${newId}" class="accordion-collapse collapse show" aria-labelledby="heading-${newId}" data-bs-parent="#accordionStage">
                    <div class="accordion-body">

                        <div class="form-group">
                            <label>{{ __('locallang.select_stage_item') }}</label>
                            <select class="form-control" name="stage_list_ids[]" required>
                                <option value="" disabled selected>{{ __('locallang.select_stage_item') }}</option>
                                @foreach($stageLists as $stageList)
                                    <option value="{{ $stageList->id }}">{{ $stageList->title }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="date">{{ __('locallang.date')  }}</label>
                            <input type="date" name="new_stage_dates[]" value="{{ old('new_stage_dates', $stage?->date ?? now()->format('Y-m-d')) }}" class="form-control" style="max-width: 200px;">
                                @error('date') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>


                        <div class="form-group">
                            <label>{{ __('locallang.select_departure_city') }}</label>
                            <select class="form-control" name="new_stage_departure_cities_ids[]">
                                <option value="" disabled selected>{{ __('locallang.select_departure_city') }}</option>
                                @foreach($cities as $departureCity)
                                    <option value="{{ $departureCity->id }}">{{ $departureCity->title }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>{{ __('locallang.select_arrival_city') }}</label>
                            <select class="form-control" name="new_stage_arrival_cities_ids[]">
                                <option value="" disabled selected>{{ __('locallang.select_arrival_city') }}</option>
                                @foreach($cities as $arrivalCity)
                                    <option value="{{ $arrivalCity->id }}">{{ $arrivalCity->title }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>{{ __('locallang.select_intermediate_city') }}</label>
                            <select class="form-control" name="new_stage_intermediate_cities_ids[]">
                                <option value="" disabled selected>{{ __('locallang.select_intermediate_city') }}</option>
                                @foreach($cities as $intermediateCity)
                                    <option value="{{ $intermediateCity->id }}">{{ $intermediateCity->title }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <!-- <label>{{ __('locallang.title') }}</label> -->
                            <input type="hidden" class="form-control" name="stage_titles[]" value="default title">
                            <input type="hidden" name="is_new[]" value="1"> <!-- Новый этап -->
                            <input type="hidden" class="is_deleted" name="is_deleted[]" value="0"> <!-- Для новых этапов -->
                        </div>

                        <div class="form-group">
                            <label for="image">{{ __('locallang.image') }}</label>
                            <input type="file" class="form-control" name="new_stage_images[]">
                        </div>

                        <button type="button" class="btn btn-danger remove-stage">Удалить</button>
                    </div>
                </div>
            </div>
        <hr>
`;
        container.appendChild(newStageDiv);

        // Обработчик для удаления записи
        newStageDiv.querySelector('.remove-stage').addEventListener('click', function() {
            const hiddenInput = newStageDiv.querySelector('.is_deleted');
            if (hiddenInput) {
                hiddenInput.value = '1';
            }
            newStageDiv.style.display = 'none'; // Скрыть новый элемент
            // newStageDiv.remove(); // Или удалить сам элемент из DOM
        });
    });
</script>
