<div class="upload">
    <span>Договор с банком на перевод денежных средств</span>
    <form action="{{ route('profile.upload_client_data_file', [$booking, 'bank_agreement']) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="field">
            @if ($booking->bank_agreement)
                <a class="open" target="_blank" href="{{ $booking->bank_agreement }}">Открыть</a>
            @else
                <label class="input-file">
                    <input type="file" name="bank_agreement" required>
                    <span>Выберите файл</span>
                </label>
                <button><i></i></button>
            @endif
        </div>
    </form>
</div>
