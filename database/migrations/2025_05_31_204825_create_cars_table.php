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
            $table->string('title')->nullable();
            $table->string('brand');
            $table->string('model');
            $table->string('vin_number')->nullable(); // Номер кузова
            $table->string('slug')->unique()->nullable();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->date('purchase_date')->nullable();
            $table->string('auction')->nullable();
            $table->string('lot_number')->nullable();
            $table->string('price')->nullable();
            //$table->decimal('price', 10, 2)->nullable(); // Стоимость
            $table->date('loading_date')->nullable(); // Т/х дата погрузки
            $table->date('unloading_date')->nullable(); // Т/х дата выгрузки
            $table->string('broker')->nullable();
            $table->string('transport_type')->nullable();
            $table->unsignedBigInteger('category_id')->nullable(); // Внешний ключ для связи с Category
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
