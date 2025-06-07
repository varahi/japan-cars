<div class="tab-content" id="myTabContent">
    <div class="tab-pane fade show active" id="main-data" role="tabpanel" aria-labelledby="main-data-tab">
        @include('admin.news.partials.fields')
    </div>

    <div class="tab-pane fade" id="content-data" role="tabpanel" aria-labelledby="content-data-tab">
        @include('admin.news.partials.content_fields')
    </div>

    <div class="tab-pane fade" id="seo" role="tabpanel" aria-labelledby="seo-tab">
        @include('admin.misc.seo')
        {{-- <button type="button" class="btn btn-secondary" id="add-seo">Добавить SEO</button> --}}
    </div>

    <div class="tab-pane fade" id="categories" role="tabpanel" aria-labelledby="categories-tab">
        @include('admin.news.partials.categories')
    </div>
</div>
