<ul class="nav nav-tabs" id="myTab" role="tablist">
    <li class="nav-item" role="presentation">
        <a class="nav-link active" id="main-data-tab" data-bs-toggle="tab" href="#main-data"
           role="tab" aria-controls="main-data" aria-selected="true">{{ __('locallang.main_data') }}
        </a>
    </li>
    <li class="nav-item" role="presentation">
        <a class="nav-link" id="additional-data-tab" data-bs-toggle="tab" href="#additional-data"
           role="tab" aria-controls="additional-data" aria-selected="true">{{ __('locallang.additional_data') }}
        </a>
    </li>
    <li class="nav-item" role="presentation">
        <a class="nav-link" id="seo-tab" data-bs-toggle="tab" href="#seo"
           role="tab" aria-controls="seo" aria-selected="false">{{ __('locallang.seo') }}
        </a>
    </li>
    <li class="nav-item" role="presentation">
        <a class="nav-link" id="bookings-tab" data-bs-toggle="tab" href="#bookings"
           role="tab" aria-controls="bookings" aria-selected="false">{{ __('locallang.bookings') }}</a>
    </li>

{{--    <li class="nav-item" role="presentation">--}}
{{--        <a class="nav-link" id="images-tab" data-bs-toggle="tab" href="#images"--}}
{{--           role="tab" aria-controls="images" aria-selected="false">{{ __('locallang.images') }}</a>--}}
{{--    </li>--}}

    @if ($action == 'edit')
        <li class="nav-item" role="presentation">
            <a class="nav-link" id="dropzone-tab" data-bs-toggle="tab" href="#dropzone"
               role="tab" aria-controls="dropzone" aria-selected="false">{{ __('locallang.images') }}</a>
        </li>
    @endif
</ul>
