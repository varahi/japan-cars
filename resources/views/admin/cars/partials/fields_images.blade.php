<div id="image-inline-container" style="margin-top: 20px;">
    <div class="accordion" id="accordionStage">
        @if(isset($images))
            @if ($images)
                @foreach($images as $image)
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading-{{ $image->id }}">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse-{{ $image->id }}"
                                    aria-expanded="true"
                                    aria-controls="collapse-{{ $image->id }}">
                                {{--                        {{ $image->title }}--}}
                                <span class="image-title"> ID {{ $image->id }} @if($image->title) - {{ $image->title }}@endif
                        </span>
                            </button>
                        </h2>

                        <div id="collapse-{{ $image->id }}" class="accordion-collapse collapse hide"
                             aria-labelledby="heading-{{ $image->id }}" data-bs-parent="#accordionStage">
                            <div class="accordion-body">
                                <input type="hidden" name="existing_images_ids[]" value="{{ $image->id }}">
{{--                                @include('admin.cars.partials.images.title')--}}
                                @include('admin.cars.partials.images.image')
                                <input type="hidden" name="is_new[]" value="0"> <!-- Существующий этап -->
                                <input type="hidden" class="is_deleted" name="is_deleted[]" value="0"> <!-- Для отметки удаления -->
                                <br /><br />
                                <button type="button" class="btn btn-danger remove-image">{{ __('locallang.delete') }}</button>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
        @endif
    </div>
</div>

<br />
<button type="button" class="btn btn-secondary" id="add-image">{{ __('locallang.add_image') }}</button>

@include('admin.cars.partials.js.image_script')





