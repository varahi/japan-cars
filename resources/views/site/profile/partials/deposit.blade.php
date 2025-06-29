<div class="deposit" style="margin-bottom: 150px;">
    <div class="dep">
        <span>Депозит</span><p>{{ $user->deposit }} руб. </p>
    </div>
    <div class="contract">
        <form action="{{ route('profile.upload_agreement') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <span>Договор</span>
            <input type="file" name="agreement" class="form-control">
            @if ($user->agreement)
                <a class="open" target="_blank" download="" href="{{ asset('/storage/' . $user->agreement) }}">Открыть</a>
                <div class="form-group">
                    <label for="delete_agreement">{{ __('locallang.delete_agreement') }}</label><br />
                    <input type="checkbox" name="delete_agreement" id="delete_agreement" value="1">
                </div>
            @endif
             <button>Обновить</button>
        </form>
    </div>

    <div class="receipt">
        <form action="{{ route('profile.upload_receipt') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <span>Квитанция</span>
            <input type="file" name="receipt" class="form-control">
            @if ($user->receipt)
                <a class="upload" target="_blank" download="" href="{{ asset('/storage/' . $user->receipt) }}">Открыть</a>
                <div class="form-group">
                    <label for="delete_receipt">{{ __('locallang.delete_receipt') }}</label><br />
                    <input type="checkbox" name="delete_receipt" id="delete_receipt" value="1">
                </div>
            @endif
            <button>Обновить</button>
        </form>
    </div>
</div>
