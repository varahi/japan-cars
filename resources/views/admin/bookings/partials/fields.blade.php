
<div class="form-group">
    <label for="date">{{ __('locallang.date')  }}</label>
{{--    <input type="datetime-local" name="date"--}}
{{--           value="{{ old('date', $booking->date ? $booking->date->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}"--}}
{{--           class="form-control date-calendar" required>--}}

{{--    <input type="datetime-local" name="date"--}}
{{--           value="{{ old('date', $booking->date ? $booking->date->setTimezone('Asia/Vladivostok')->format('Y-m-d\TH:i') : now()->setTimezone('Asia/Vladivostok')->format('Y-m-d\TH:i')) }}"--}}
{{--           class="form-control date-calendar" required>--}}

    <input type="text"
           name="date"
           id="datepicker"
           class="form-control date-calendar date-picker"
           placeholder="дд.мм.гггг чч:мм"
           value="{{ old('date', $booking->date ? $booking->date->setTimezone('Asia/Vladivostok')->format('d.m.Y H:i') : now()->setTimezone('Asia/Vladivostok')->format('d.m.Y H:i')) }}">

    @error('date') <div class="text-danger">{{ $message }}</div> @enderror
</div>


{{-- User --}}
<div class="form-group">
    <label for="users">{{ __('locallang.users') }}</label>
    <select name="user_id" id="users" class="form-control" required>
        <option value="" disabled selected>{{ __('locallang.select_user') }}</option>
        @foreach($users as $user)
            <option value="{{ $user->id }}"
                    @if(old('user_id', $selectedUser->id ?? null) == $user->id) selected @endif>
                {{ $user->name }}
            </option>
        @endforeach
    </select>
</div>

<div class="form-group">
    <label for="registration_type">{{ __('locallang.registration_type')  }}</label>
    <select name="registration_type" id="registration_type" class="form-control" required>
        <option value="" disabled selected>{{ __('locallang.select') .' '. __('locallang.registration_type')  }}</option>
        <option value="individual" @if(old('registration_type', isset($booking) ? $booking->registration_type : null) == 'individual') selected @endif>{{ __('locallang.individual') }}</option>
        <option value="legal" @if(old('registration_type', isset($booking) ? $booking->registration_type : null) == 'legal') selected @endif>{{ __('locallang.legal') }}</option>
{{--        <option value="entrepreneur" @if(old('registration_type', isset($booking) ? $booking->registration_type : null) == 'entrepreneur') selected @endif>Индивидуальный предприниматель</option>--}}
    </select>
</div>


<div class="form-group">
    <label for="glonass_button" class="form-check-label">{{ __('locallang.glonass')  }}</label><br />
    <input type="checkbox" name="glonass_button" id="glonass_button form-check-input" value="yes"
           @if(old('glonass_button', isset($booking) && $booking->glonass_button ? 'yes' : null ) == 'yes') checked @endif>
</div>

{{--<script>--}}
{{--    flatpickr("#datepicker", {--}}
{{--        enableTime: true,        // Включить выбор времени--}}
{{--        dateFormat: "d.m.Y H:i", // Формат даты (день.месяц.год часы:минуты)--}}
{{--        time_24hr: true,         // 24-часовой формат времени--}}
{{--        locale: "ru",            // Русский язык--}}
{{--        static: false,           // Календарь будет закрываться после выбора--}}
{{--        allowInput: false,       // Запретить ручной ввод (только выбор из календаря)--}}
{{--        minuteIncrement: 15,     // Шаг минут (опционально)--}}
{{--        onClose: function() {     // Дополнительные действия при закрытии--}}
{{--            console.log("Календарь закрыт");--}}
{{--        }--}}
{{--    });--}}
{{--</script>--}}
