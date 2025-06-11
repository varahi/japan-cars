<div class="form-group">
    <label>{{ __('locallang.select_intermediate_city') }}</label>
    <select class="form-control" name="stage_intermediate_cities_ids[{{ $stage->id }}]">
        <option value="" disabled selected>{{ __('locallang.select_intermediate_city') }}</option>
        @foreach($cities as $intermediateCity)
            <option value="{{ $intermediateCity->id }}" {{ $intermediateCity->id == $stage->intermediate_city_id ? 'selected' : '' }}>
                {{ $intermediateCity->title }}
            </option>
        @endforeach
    </select>
</div>
