<div class="upload">
    <span>Квитанция об оплате пошлины</span>
    <form action="{{ route('profile.upload_client_data_file', [$booking, 'payment_receipt']) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="field">
            @if ($booking->payment_receipt)
                <a class="open" target="_blank" href="{{ $booking->payment_receipt }}">Открыть</a>
            @else
                <label class="input-file">
                    <input type="file" name="payment_receipt" required>
                    <span>Выберите файл</span>
                </label>
                <button><i></i></button>
            @endif
        </div>
    </form>
</div>
