<div class="tab-content" id="myTabContent">
    <div class="tab-pane fade show active" id="main-data" role="tabpanel" aria-labelledby="main-data-tab">
        @include('admin.cars.partials.fields')
    </div>

    <div class="tab-pane fade show" id="additional-data" role="tabpanel" aria-labelledby="additional-data-tab">
        @include('admin.cars.partials.fields_additional')
    </div>

    <div class="tab-pane fade" id="seo" role="tabpanel" aria-labelledby="seo-tab">
        @include('admin.misc.seo', ['model' => $car])
    </div>

{{--    <div class="tab-pane fade" id="categories" role="tabpanel" aria-labelledby="categories-tab">--}}
{{--        @include('admin.news.partials.categories')--}}
{{--    </div>--}}
</div>
