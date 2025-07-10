<div id="stage-inline-container" style="margin-top: 20px;">
    <div class="accordion" id="accordionStage">
        @foreach($stages as $stage)
            <div class="accordion-item">
                <h2 class="accordion-header" id="heading-{{ $stage->id }}">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapse-{{ $stage->id }}"
                            aria-expanded="true"
                            aria-controls="collapse-{{ $stage->id }}">
{{--                        {{ $stage->title }}--}}
                        <span class="stage-title"> ID {{ $stage->id }} -
                            {{ optional($stageLists->firstWhere('id', $stage->stage_list_id))->title ?? __('locallang.select') }}
                            @if($stage->date) - {{ $stage->date }}@endif
                        </span>
                    </button>
                </h2>

                <div id="collapse-{{ $stage->id }}" class="accordion-collapse collapse hide" aria-labelledby="heading-{{ $stage->id }}" data-bs-parent="#accordionStage">
                    <div class="accordion-body">
                        <input type="hidden" name="existing_stage_ids[]" value="{{ $stage->id }}">
                        @include('admin.bookings.partials.stages.stage_list')
                        @include('admin.bookings.partials.stages.date')
{{--                        @include('admin.bookings.partials.stages.departure_city')--}}
{{--                        @include('admin.bookings.partials.stages.arrival_city')--}}
{{--                        @include('admin.bookings.partials.stages.intermediate_city')--}}
                        @include('admin.bookings.partials.stages.title')
{{--                        @include('admin.bookings.partials.stages.image')--}}
                        @include('admin.bookings.partials.stages.dropzone_images')
                        <br /><br />
                        <button type="button" class="btn btn-danger remove-stage">{{ __('locallang.delete') }}</button>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<br />
<button type="button" class="btn btn-secondary" id="add-stage">{{ __('locallang.add_stage') }}</button>

@include('admin.bookings.partials.js.stage_script')

<script>
    // Инициализируем Flatpickr для всех полей с классом .date-picker
    document.querySelectorAll('.date-picker').forEach(input => {
        flatpickr(input, {
            enableTime: true,        // Включить выбор времени
            dateFormat: "d.m.Y H:i", // Формат даты (день.месяц.год часы:минуты)
            time_24hr: true,         // 24-часовой формат времени
            locale: "ru",            // Русский язык
            static: false,           // Календарь будет закрываться после выбора
            allowInput: false,       // Запретить ручной ввод (только выбор из календаря)
            minuteIncrement: 15,     // Шаг минут (опционально)
            defaultDate: input.value || "today",  // Текущая дата, если нет значения
        });
    });
</script>
