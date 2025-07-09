<div class="tab-content" id="myTabContent">
    <div class="tab-pane fade show active" id="main-data" role="tabpanel" aria-labelledby="main-data-tab">
        @include('admin.cars.partials.fields')
    </div>

    <div class="tab-pane fade" id="additional-data" role="tabpanel" aria-labelledby="additional-data-tab">
        @include('admin.cars.partials.fields_additional')
    </div>

    <div class="tab-pane fade" id="seo" role="tabpanel" aria-labelledby="seo-tab">
        @include('admin.misc.seo', ['model' => $car])
    </div>

    <div class="tab-pane fade" id="bookings" role="tabpanel" aria-labelledby="bookings-tab">
        @include('admin.cars.partials.fields_bookings')
    </div>

{{--    <div class="tab-pane fade" id="images" role="tabpanel" aria-labelledby="images-tab">--}}
{{--        @include('admin.cars.partials.fields_images')--}}
{{--    </div>--}}

    @if ($action == 'edit')
        <div class="tab-pane fade" id="dropzone" role="tabpanel" aria-labelledby="dropzone-tab">
            @include('admin.cars.partials.fields_dropzone')
        </div>
    @endif
</div>
