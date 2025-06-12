<div class="form-group">
    <label>{{ __('locallang.select_departure_city') }}</label>
    <select class="form-control" name="stage_departure_cities_ids[{{ $stage->id }}]">
        <option value="" disabled selected>{{ __('locallang.select_departure_city') }}</option>
        @foreach($cities as $departureCity)
            <option value="{{ $departureCity->id }}" {{ $departureCity->id == $stage->departure_city_id ? 'selected' : '' }}>
                {{ $departureCity->title }}
            </option>
        @endforeach
    </select>
</div>
