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
