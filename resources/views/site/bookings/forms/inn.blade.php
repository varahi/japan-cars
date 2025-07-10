<div class="upload">
    <span>ИНН</span>
<form action="{{ route('profile.upload_client_data_file', [$booking, 'inn']) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="field">
        @if ($booking->inn)
            <a class="open" target="_blank" href="{{ $booking->inn }}">Открыть</a>
        @else
            <label class="input-file">
                <input type="file" name="inn" required>
                <span>Выберите файл</span>
            </label>
            <button><i></i></button>
        @endif
    </div>
</form>
</div>
