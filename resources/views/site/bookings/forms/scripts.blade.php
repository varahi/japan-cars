<script>
    $(document).ready(function() {
        // Обработка изменения радиокнопки 'registration_type'
        $('input[name="radio"]').change(function() {
            var registrationType = $(this).val();
            var bookingId = $(this).data('booking-id');

            $.ajax({
                url: '{{ route("booking.update.type") }}',
                type: 'POST',
                data: {
                    booking_id: bookingId,
                    registration_type: registrationType,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
                    }
                },
                error: function(xhr) {
                    toastr.error('Произошла ошибка. Попробуйте еще раз.');
                }
            });
        });

        // Обработка изменения радиокнопки 'glonass_button'
        $('input[name="glonass_button"]').change(function() {
            var glonassValue = $(this).val();
            var bookingId = $(this).data('booking-id');

            $.ajax({
                url: '{{ route("booking.update.glonass") }}',
                type: 'POST',
                data: {
                    booking_id: bookingId,
                    glonass_button: glonassValue,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
                    }
                },
                error: function(xhr) {
                    toastr.error('Произошла ошибка. Попробуйте еще раз.');
                }
            });
        });
    });
</script>
