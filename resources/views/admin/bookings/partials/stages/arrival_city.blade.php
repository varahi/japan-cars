<div class="form-group">
    <label>{{ __('locallang.select_arrival_city') }}</label>
    <select class="form-control" name="stage_arrival_cities_ids[{{ $stage->id }}]">
        <option value="" disabled selected>{{ __('locallang.select_arrival_city') }}</option>
        @foreach($cities as $arrivalCity)
            <option value="{{ $arrivalCity->id }}" {{ $arrivalCity->id == $stage->arrival_city_id ? 'selected' : '' }}>
                {{ $arrivalCity->title }}
            </option>
        @endforeach
    </select>
</div>
