<div class="tab-content" id="myTabContent">
    <div class="tab-pane fade show active" id="main-data" role="tabpanel" aria-labelledby="main-data-tab">
        @include('admin.bookings.partials.fields')
    </div>

    <div class="tab-pane fade show" id="stages-data" role="tabpanel" aria-labelledby="stages-data-tab">
        @include('admin.bookings.partials.stages')
    </div>

    <div class="tab-pane fade show" id="logistics-data" role="tabpanel" aria-labelledby="logistics-data-tab">
        @include('admin.bookings.partials.fields_logistics_data')
    </div>

    <div class="tab-pane fade show" id="client-data" role="tabpanel" aria-labelledby="client-data-tab">
        @include('admin.bookings.partials.fields_client_data')
    </div>
</div>
