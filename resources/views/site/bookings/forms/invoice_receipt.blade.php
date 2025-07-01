<div class="upload">
    <span>Квитанция об оплате инвойса</span>
    <form action="{{ route('profile.upload_client_data_file', [$booking, 'invoice_receipt']) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <input type="hidden" name="_token" value="" autocomplete="off">
        <input type="hidden" name="_method" value="PUT">
        <div class="field">
            @if ($booking->invoice_receipt)
                <a class="open" target="_blank" href="{{ $booking->invoice_receipt }}">Открыть</a>
            @else
                <label class="input-file">
                    <input type="file" name="invoice_receipt" required>
                    <span>Выберите файл</span>
                </label>
                <button><i></i></button>
            @endif
        </div>
    </form>
</div>
