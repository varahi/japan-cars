<div id="image-inline-container" style="margin-top: 20px;">
    <div class="accordion" id="accordionStage">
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

                        <div class="form-group">
                            <label for="title">{{ __('locallang.title')  }}</label>
                            <input type="text" name="image_titles[]" value="{{ old('image_titles', $image?->title ?? '') }}" class="form-control">
                            @error('date') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="form-group">
                            <label>{{ __('locallang.image') }}</label>
                            <input type="file" class="form-control" name="image_paths[{{ $image->id }}]" value="{{ $image->path }}">
                        </div>

                        @if(isset($image->path))
                            @if ($image->path)
                                <img src="{{ asset('/storage/' . $image->path) }}" alt="{{ $image->title }}" class="img-thumbnail" style="max-width: 640px;">
                            @endif
                        @endif

                        <input type="hidden" name="is_new[]" value="0"> <!-- Существующий этап -->
                        <input type="hidden" class="is_deleted" name="is_deleted[]" value="0"> <!-- Для отметки удаления -->

                        <br /><br />
                        <button type="button" class="btn btn-danger remove-image">{{ __('locallang.delete') }}</button>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<br />
<button type="button" class="btn btn-secondary" id="add-image">{{ __('locallang.add_image') }}</button>

@include('admin.cars.partials.js.image_script')





