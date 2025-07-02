<div class="upload">
    <span>Кнопка ГЛОНАСС</span>
    <div class="form_toggle">
        <div class="form_toggle-item item-1">
            <input id="fid-1" type="radio" name="glonass_button" value="0"
                   data-booking-id="{{ $booking->id }}"
                {{ $booking->glonass_button == 0 ? 'checked' : '' }}>
            <label for="fid-1">Нет</label>
        </div>
        <div class="form_toggle-item item-2">
            <input id="fid-2" type="radio" name="glonass_button" value="1"
                   data-booking-id="{{ $booking->id }}"
                {{ $booking->glonass_button == 1 ? 'checked' : '' }}>
            <label for="fid-2">Да</label>
        </div>
    </div>
</div>

