<div class="upload">
    <span>Снилс</span>
<form action="{{ route('profile.upload_client_data_file', [$booking, 'snils']) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="field">
        @if ($booking->snils)
            <a class="open" target="_blank" href="{{ $booking->snils }}">Открыть</a>
        @else
            <label class="input-file">
                <input type="file" name="snils" required>
                <span>Выберите файл</span>
            </label>
            <button><i></i></button>
        @endif
    </div>
</form>
</div>
