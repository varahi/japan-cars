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

{{--<script>--}}
{{--    $(document).ready(function() {--}}
{{--        $('input[name="radio"]').change(function() {--}}
{{--            // Получите выбранное значение--}}
{{--            var registrationType = $(this).val();--}}
{{--            var bookingId = $(this).data('booking-id');--}}

{{--            // AJAX запрос--}}
{{--            $.ajax({--}}
{{--                url: '{{ route("booking.update.type") }}',--}}
{{--                type: 'POST',--}}
{{--                data: {--}}
{{--                    booking_id: bookingId,--}}
{{--                    registration_type: registrationType,--}}
{{--                    _token: '{{ csrf_token() }}'--}}
{{--                },--}}
{{--                success: function(response) {--}}
{{--                    if (response.success) {--}}
{{--                        toastr.success(response.message); // Успешное обновление--}}
{{--                    }--}}
{{--                },--}}
{{--                error: function(xhr) {--}}
{{--                    toastr.error('Произошла ошибка. Попробуйте еще раз.'); // Ошибка--}}
{{--                }--}}
{{--            });--}}
{{--        });--}}
{{--    });--}}
{{--</script>--}}
