<div class="upload">
    <span>Подписанный договор с брокером</span>
    <form action="{{ route('profile.upload_client_data_file', [$booking, 'broker_agreement']) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="field">
            @if ($booking->broker_agreement)
                <a class="open" target="_blank" href="{{ $booking->broker_agreement }}">Открыть</a>
            @else
                <label class="input-file">
                    <input type="file" name="broker_agreement" required>
                    <span>Выберите файл</span>
                </label>
                <button><i></i></button>
            @endif
        </div>
    </form>
</div>
