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
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('direction')->nullable();
            $table->string('shipping_cost')->nullable();
            $table->string('bank_agreement')->nullable();
            $table->string('statement')->nullable();
            $table->string('passport_1')->nullable();
            $table->string('passport_2')->nullable();
            $table->string('passport_3')->nullable();
            $table->string('passport_4')->nullable();
            $table->string('invoice_receipt')->nullable();
            $table->string('delivery_contract')->nullable();
            $table->string('additional_1')->nullable();
            $table->string('additional_2')->nullable();
            $table->string('additional_3')->nullable();
            $table->string('dop1')->nullable();
            $table->string('dop2')->nullable();
            $table->string('dop3')->nullable();
            $table->string('inn')->nullable();
            $table->string('snils')->nullable();
            $table->integer('position')->default(0); // Позиция по умолчанию
            $table->boolean('is_hidden')->default(false); // Статус активности
            $table->boolean('cruser_id')->default(0); // id создавшего пользователя
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['direction']);
            $table->dropColumn(['shipping_cost']);
        });
    }
};
