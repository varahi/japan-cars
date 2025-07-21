<div id="request_transportation_modal" class="rc_modal">
    <div class="request-content" style="margin-top: 50px;">
        <span class="request_close request_transportation_close">&times;</span>
        <form id="request_form" action="{{ route('request_transportation_form.store') }}" method="POST">
            @csrf
            <h3>{{ __('locallang.leave_request')}}</h3>
            <input type="text" name="name" placeholder="ФИО *" required>
            <input type="text" name="phone" placeholder="Телефон *" class="phone-input" required>
            <input type="text" name="car" placeholder="Автомобиль *" required>
            <input type="text" name="car_type" placeholder="Тип автомобиля">
            <input type="text" name="delivery_direction" placeholder="Город доставки">
            <input type="hidden" name="price" placeholder="Стоимость">
            <textarea type="text" name="message" placeholder="Комментарий"></textarea>
            @include('partials.forms.partials.personal_data')
            <button type="submit">{{ __('locallang.send_request')}}</button>
        </form>
    </div>
</div>
