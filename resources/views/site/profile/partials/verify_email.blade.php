<div style="margin-top: 30px;" class="verify_mail">
    @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
        <span style="color: #ff0000">{{ __('messages.email_not_verified') }}</span>
        <div class="custom-button">
            <form id="send-verification" method="post" action="{{ route('verification.send') }}">
                @csrf
                <button form="send-verification" class="">
                    {{ __('messages.verify_email') }}
                </button>
            </form>
        </div>
    @endif
</div>
