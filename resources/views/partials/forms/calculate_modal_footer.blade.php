<div id="calculate_modal_footer" class="cl_modal">
    <div class="calculate-content">
        <span class="calculate_close calculate_close_footer">&times;</span>
        <form id="calculate_form_footer" action="{{ route('calculate_form.store') }}" method="POST">
            @csrf
            <h3>{{ __('locallang.calculate_auto')  }}</h3>
            <input type="text" name="name" placeholder="ФИО *" required>
            <input type="text" name="email" placeholder="Email *" required>
            <input type="text" name="city" placeholder="Город">
            <input type="text" name="brand" placeholder="Марка">
            <input type="text" name="year" placeholder="Год">
            <input type="text" name="phone" placeholder="Телефон">
            <button type="submit">{{ __('locallang.get_calculate')  }}</button>
        </form>
    </div>
</div>
