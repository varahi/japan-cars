<div class="upload additional-form">
    <span>Дополнительное поле 1</span>
    <form action="{{ route('profile.upload_client_data_file', [$booking, 'additional_1']) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="field">
            @if ($booking->additional_1)
                <a class="open" target="_blank" href="{{ $booking->additional_1 }}">Открыть</a>
            @else
                <label class="input-file">
                    <input type="file" name="additional_1" required>
                    <span>Выберите файл</span>
                </label>
                <button><i></i></button>
            @endif
        </div>
    </form>
</div>

<div class="upload additional-form">
    <span>Дополнительное поле 2</span>
    <form action="{{ route('profile.upload_client_data_file', [$booking, 'additional_2']) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="field">
            @if ($booking->additional_2)
                <a class="open" target="_blank" href="{{ $booking->additional_2 }}">Открыть</a>
            @else
                <label class="input-file">
                    <input type="file" name="additional_2" required>
                    <span>Выберите файл</span>
                </label>
                <button><i></i></button>
            @endif
        </div>
    </form>
</div>

<div class="upload additional-form">
    <span>Дополнительное поле 3</span>
    <form action="{{ route('profile.upload_client_data_file', [$booking, 'additional_3']) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="field">
            @if ($booking->additional_3)
                <a class="open" target="_blank" href="{{ $booking->additional_3 }}">Открыть</a>
            @else
                <label class="input-file">
                    <input type="file" name="additional_3" required>
                    <span>Выберите файл</span>
                </label>
                <button><i></i></button>
            @endif
        </div>
    </form>
</div>
