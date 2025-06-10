<div class="tab-content" id="myTabContent">
    <div class="tab-pane fade show active" id="main-data" role="tabpanel" aria-labelledby="main-data-tab">
        @include('admin.bookings.partials.fields')
    </div>

    <div class="tab-pane fade show" id="additional-data" role="tabpanel" aria-labelledby="additional-data-tab">
        @include('admin.bookings.partials.fields_documents')
    </div>

    <div class="tab-pane fade show" id="stages-data" role="tabpanel" aria-labelledby="stages-data-tab">
        @include('admin.bookings.partials.stages')
    </div>

</div>
