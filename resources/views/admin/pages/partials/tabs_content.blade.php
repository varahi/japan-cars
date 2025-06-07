<div class="tab-content" id="myTabContent">
    <div class="tab-pane fade show active" id="main-data" role="tabpanel" aria-labelledby="main-data-tab">
        @include('admin.pages.partials.fields')
    </div>

    <div class="tab-pane fade" id="content-data" role="tabpanel" aria-labelledby="content-data-tab">
        @include('admin.pages.partials.content_fields')
    </div>

    <div class="tab-pane fade" id="seo" role="tabpanel" aria-labelledby="seo-tab">
        @include('admin.misc.seo')
    </div>
</div>
