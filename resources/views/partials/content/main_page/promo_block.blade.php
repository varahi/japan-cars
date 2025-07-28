<section id="main_promo">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="promo_block">
                    <div class="info">
                        <h3>Хотите заказать автомобиль?</h3>
                        <form id="main_form_calculate" action="{{ route('simple_calculate_form.store') }}" method="POST">
                            @csrf

                            <input type="text" name="name" placeholder="Имя *" required>
                            <input type="text" name="phone" class="phone-input" placeholder="Телефон *" required>
                            <textarea type="text" name="message" placeholder="Укажите марку, модель, год и другие пожелания"></textarea>
                            <span>Нажимая кнопку "Расчитать стоимость", я соглашаюсь с условиями
                                <a href="{{ route('pages.show', 'obrabotka-personalnyh-dannyh') }}" target="_blank">обработки персональных данных</a>
                            </span>
                            <div class="promo_btn"><button id="calculate">Расчитать стоимость</button></div>
                        </form>
                    </div>
                    <div class="image">
                        <img src="{{ asset('site/img/promo_img.png') }}" alt="Автомобиль">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
