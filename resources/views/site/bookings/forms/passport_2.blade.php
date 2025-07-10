<form action="{{ route('profile.upload_client_data_file', [$booking, 'passport_2']) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="field">
        @if ($booking->passport_2)
            <a class="open" target="_blank" href="{{ $booking->passport_2 }}">Открыть</a>
        @else
            <label class="input-file">
                <input type="file" name="passport_2" required>
                <span>Выберите файл</span>
            </label>
            <button><i></i></button>
        @endif
    </div>
</form>
