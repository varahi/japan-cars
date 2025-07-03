<h3>{{ __('locallang.calculate_auto')  }}</h3>
<input type="text" name="name" placeholder="Имя *" required>
<input type="text" name="phone" class="phone-input" placeholder="Телефон *" required>
<input type="text" name="city" placeholder="Город">
<input type="text" name="brand" placeholder="Марка">
<input type="text" name="year" placeholder="Год">
<input type="text" name="email" placeholder="Email *" required>
@include('partials.forms.partials.personal_data')
<button type="submit">{{ __('locallang.get_calculate')  }}</button>
