<section id="main_promo">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="promo_block">
                    <div class="info">
                        <h3>Хотите заказать автомобиль?</h3>
                        <form id="{{ $form_id  }}" class="main_form_calculate" action="{{ route('simple_calculate_form.store') }}" method="POST">
                            @csrf
                            <div id="{{ $form_fields }}" class="form_fields">
                                <input type="text" name="name" placeholder="Имя *" required>
                                <input type="text" name="phone" class="phone-input" placeholder="Телефон *" required>
                                <textarea type="text" name="message" placeholder="Укажите марку, модель, год и другие пожелания"></textarea>
                                <span>Нажимая кнопку "Рассчитать стоимость", я соглашаюсь с условиями
                                    <a href="{{ route('pages.show', 'obrabotka-personalnyh-dannyh') }}" target="_blank">обработки персональных данных</a>
                                </span>
                                <div class="promo_btn"><button id="calculate" type="submit">Рассчитать стоимость</button></div>
                            </div>
                            <div id="{{ $success_message }}" style="display: none;">
                                <h4>Ваша заявка на расчет успешно отправлена!<br> В ближайшее время с вами свяжется менеджер</h4>
                            </div>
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

<script>
    document.getElementById('{{ $form_id }}').addEventListener('submit', function(e) {
        e.preventDefault();

        var form = this;
        var formData = new FormData(form);
        var submitButton = document.getElementById('calculate');

        // Блокируем кнопку на время отправки
        submitButton.disabled = true;
        submitButton.textContent = 'Отправка...';

        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    // Скрываем поля формы и показываем сообщение об успехе
                    document.getElementById('{{ $form_fields }}').style.display = 'none';
                    document.getElementById('{{ $success_message }}').style.display = 'block';
                } else {
                    alert('Произошла ошибка при отправке формы');
                    submitButton.disabled = false;
                    submitButton.textContent = 'Рассчитать стоимость';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Произошла ошибка при отправке формы');
                submitButton.disabled = false;
                submitButton.textContent = 'Рассчитать стоимость';
            });
    });
</script>
