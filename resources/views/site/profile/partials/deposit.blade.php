<div class="deposit" style="margin-bottom: 150px;">
    <div class="dep">
        @if ($user->deposit == '')
            <span>Депозит</span><p>0 руб. </p>
        @else
            <span>Депозит</span><p>{{ $user->deposit }} руб. </p>
        @endif
    </div>
    <div class="contract">
        <form action="{{ route('profile.upload_agreement') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <span>Договор</span>
            @if ($user->agreement)
                <a class="open" target="_blank" download="" href="{{ asset('/storage/' . $user->agreement) }}">Открыть</a>
            @else
                <input type="file" name="agreement" class="form-control">
                <button>Обновить</button>
            @endif
        </form>
    </div>

    <div class="receipt">
        <form action="{{ route('profile.upload_receipt') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <span>Квитанция</span>
            @if ($user->receipt)
                <a class="upload" target="_blank" download="" href="{{ asset('/storage/' . $user->receipt) }}">Открыть</a>
            @else
                <input type="file" name="receipt" class="form-control">
                <button>Обновить</button>
            @endif
        </form>
    </div>
</div>
