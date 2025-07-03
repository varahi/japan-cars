<div id="backcall_modal" class="bc_modal">
    <div class="backcall-content">
        <span class="backcall_close">&times;</span>
        <form action="{{ route('feedback_form.store') }}" method="POST" id="backcall_form">
            @csrf
            <h3>{{ __('locallang.callback')  }}</h3>
            <input type="text" name="name" placeholder="Имя">
            <input type="text" name="phone" class="phone-input" placeholder="Телефон">
            @include('partials.forms.partials.personal_data')
            <button type="submit">{{ __('locallang.order_call')  }}</button>
        </form>
    </div>
</div>
