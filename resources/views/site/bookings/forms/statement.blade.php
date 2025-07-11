<div class="upload">
    <span>Заявление на перевод</span>
    <form action="{{ route('profile.upload_client_data_file', [$booking, 'statement']) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="field">
            @if ($booking->statement)
                <a class="open" target="_blank" href="{{ $booking->statement }}">Открыть</a>
            @else
                <label class="input-file">
                    <input type="file" name="statement" required>
                    <span>Выберите файл</span>
                </label>
                <button><i></i></button>
            @endif
        </div>
    </form>
</div>
