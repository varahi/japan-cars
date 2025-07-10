<form action="{{ route('profile.upload_client_data_file', [$booking, 'passport_4']) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="field">
        @if ($booking->passport_4)
            <a class="open" target="_blank" href="{{ $booking->passport_4 }}">Открыть</a>
        @else
            <label class="input-file">
                <input type="file" name="passport_4" required>
                <span>Выберите файл</span>
            </label>
            <button><i></i></button>
        @endif
    </div>
</form>
