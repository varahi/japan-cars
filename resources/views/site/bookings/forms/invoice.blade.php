{{--<div class="upload">--}}
{{--    <span>{{ __('locallang.invoice') }}</span>--}}
{{--    <form action="{{ route('profile.upload_client_data_file', [$booking, 'invoice']) }}" method="POST" enctype="multipart/form-data">--}}
{{--        @csrf--}}
{{--        @method('PUT')--}}

{{--        <div class="field">--}}
{{--            @if ($booking->invoice)--}}
{{--                <a class="open" target="_blank" href="{{ $booking->invoice }}">Открыть</a>--}}
{{--            @else--}}
{{--                <label class="input-file">--}}
{{--                    <input type="file" name="invoice" required>--}}
{{--                    <span>Выберите файл</span>--}}
{{--                </label>--}}
{{--                <button><i></i></button>--}}
{{--            @endif--}}
{{--        </div>--}}
{{--    </form>--}}
{{--</div>--}}

<div class="upload">
    <span>{{ __('locallang.invoice') }}</span>
        @if ($booking->invoice)
            <a class="open" target="_blank" href="{{ $booking->invoice }}">Открыть</a>
        @else
            <p>Не готов</p>
      @endif
</div>
