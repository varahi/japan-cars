<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('documents_scans')->nullable(); // Скан документов для таможенного оформления
            $table->string('broker_agreement')->nullable(); // Договор с брокером
            $table->string('passport')->nullable(); //  паспорт
            $table->string('inn')->nullable(); // inn
            $table->boolean('agreement')->nullable();
            $table->string('invoice_payment')->nullable(); // инвойс на оплату
            $table->string('payment_receipt')->nullable(); // скан квитанция об оплате
            $table->string('signed_agreement')->nullable(); // подписанный договор с брокером
            $table->string('registration_type')->nullable(); // Физик или юрик
            $table->boolean('glonass_button')->default(false); // Кнопка ГЛОНАСС
            $table->text('logistics_information')->nullable(); // Доп. Логистическая информация
            $table->unsignedBigInteger('user_id'); // Добавляем поле для внешнего ключа на пользователя
            $table->foreign('user_id')->references('id')->on('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
