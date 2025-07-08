<div id="request_modal" class="rc_modal">
    <div class="request-content">
        <span class="request_close">&times;</span>
        <form id="request_form" action="{{ route('request_form.store') }}" method="POST">
            @csrf
            <h3>{{ __('locallang.leave_request')}}</h3>
            <input type="text" name="name" placeholder="ФИО *" required>
            <input type="text" class="phone-input" name="phone" placeholder="Телефон *" required>
            <input type="text" name="email" placeholder="Email">
            <input type="text" name="city" placeholder="Город">
            <textarea type="text" name="message" placeholder="Описание вопроса *"></textarea>
            @include('partials.forms.partials.personal_data')
            <button type="submit">{{ __('locallang.send_request')}}</button>
        </form>
    </div>
</div>
