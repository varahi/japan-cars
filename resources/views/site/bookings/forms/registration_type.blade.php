<div class="upload">
    <span>Вид оформления</span>
    <div class="form_radio_btn">
        <input id="radio-1" type="radio" name="radio" value="individual"
               data-booking-id="{{ $booking->id }}"
            {{ $booking->registration_type == 'individual' ? 'checked' : '' }}>
        <label for="radio-1">Физическое лицо</label>
    </div>

    <div class="form_radio_btn">
        <input id="radio-2" type="radio" name="radio" value="legal"
               data-booking-id="{{ $booking->id }}"
            {{ $booking->registration_type == 'legal' ? 'checked' : '' }}>
        <label for="radio-2">Юридическое лицо</label>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('input[name="radio"]').change(function() {
            // Получите выбранное значение
            var registrationType = $(this).val(); // Получаем значение
            // Получите ID бронирования
            var bookingId = $(this).data('booking-id');

            // AJAX запрос
            $.ajax({
                url: '{{ route("booking.update.type") }}', // URL на ваш маршрут
                type: 'POST',
                data: {
                    booking_id: bookingId,
                    registration_type: registrationType, // Отправляем registration_type
                    _token: '{{ csrf_token() }}' // Не забудьте включить CSRF-токен
                },
                success: function(response) {
                    if (response.success) {
                        alert(response.message); // Успешное обновление
                    }
                },
                error: function(xhr) {
                    // Обработка ошибок
                    alert('Произошла ошибка. Попробуйте еще раз.');
                }
            });
        });
    });
</script>
