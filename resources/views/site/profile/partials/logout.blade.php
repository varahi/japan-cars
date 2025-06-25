<div class="logout">
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <div class="head_btn">
            <button>{{ __('profile.logout') }}</button>
        </div>
    </form>
</div>
