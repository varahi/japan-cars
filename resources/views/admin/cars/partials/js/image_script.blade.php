<script>
    // Обработчик для кнопок удаления на существующих этапах
    document.querySelectorAll('.remove-image').forEach(button => {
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

    document.getElementById('add-image').addEventListener('click', function() {
        const container = document.getElementById('image-inline-container');
        const newStageDiv = document.createElement('div');
        const newId = Date.now(); // Используем уникальный идентификатор для новых этапов
        newStageDiv.innerHTML = `


        <div class="form-group">
            <label for="title">{{ __('locallang.title')  }}</label>
            <input type="text" name="new_car_images[]" value="{{ old('new_car_images', $stage?->title ?? '') }}" class="form-control">
            @error('title') <div class="text-danger">{{ $message }}</div> @enderror
        </div>


        <div class="form-group">
                <!-- <label>{{ __('locallang.title') }}</label> -->
                            <input type="hidden" class="form-control" name="image_titles[]" value="default title">
                            <input type="hidden" name="is_new[]" value="1"> <!-- Новый этап -->
                            <input type="hidden" class="is_deleted" name="is_deleted[]" value="0"> <!-- Для новых этапов -->
                        </div>

                        <div class="form-group">
                            <label for="image">{{ __('locallang.image') }}</label>
                            <input type="file" class="form-control" name="new_car_images[]">
                        </div>
                        <button type="button" class="btn btn-danger remove-image">Удалить</button>
                    </div>
                </div>
            </div>
        <hr>
`;
        container.appendChild(newStageDiv);

        // Обработчик для удаления записи
        newStageDiv.querySelector('.remove-image').addEventListener('click', function() {
            const hiddenInput = newStageDiv.querySelector('.is_deleted');
            if (hiddenInput) {
                hiddenInput.value = '1';
            }
            newStageDiv.style.display = 'none'; // Скрыть новый элемент
            // newStageDiv.remove(); // Или удалить сам элемент из DOM
        });
    });
</script>
