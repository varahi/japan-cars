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
                            {{ optional($stageLists->firstWhere('id', $stage->stage_list_id))->title ?? __('locallang.select') }} -
                            {{ isset($stage->date)  ? \Carbon\Carbon::parse($stage->date)->format(config('app.date_format')) : '' }}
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

