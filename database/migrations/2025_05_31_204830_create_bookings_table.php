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
            $table->string('documents_scans'); // Скан документов для таможенного оформления
            $table->string('broker_agreement'); // Договор с брокером
            $table->string('passport');
            $table->string('inn');
            $table->boolean('agreement');
            $table->string('invoice_payment');
            $table->string('payment_receipt');
            $table->string('signed_agreement');
            $table->string('registration_type'); // Физик или юрик
            $table->boolean('glonass_button')->default(false); // Кнопка ГЛОНАСС
            $table->text('logistics_information');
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
