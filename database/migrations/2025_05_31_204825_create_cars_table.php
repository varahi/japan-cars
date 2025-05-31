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
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->string('brand');
            $table->string('model');
            $table->string('vin_number'); // Номер кузова
            $table->string('slug')->unique();
            $table->date('purchase_date');
            $table->string('auction');
            $table->string('lot_number');
            $table->decimal('price', 10, 2); // Стоимость
            $table->date('loading_date'); // Т/х дата погрузки
            $table->date('unloading_date'); // Т/х дата выгрузки
            $table->string('broker');
            $table->string('transport_type');
            $table->unsignedBigInteger('category_id'); // Внешний ключ для связи с Category
            $table->timestamps();

            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
