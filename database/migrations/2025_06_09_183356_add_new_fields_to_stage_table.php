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
        Schema::table('stages', function (Blueprint $table) {
            $table->foreignId('stage_list_id')->constrained()->onDelete('cascade'); // Связь Many-To-Many
            $table->string('image')->nullable();
            $table->dateTime('date')->nullable();
            $table->foreignId('departure_city_id')->nullable()->constrained('cities'); // Связь Many-To-One с моделью City
            $table->foreignId('arrival_city_id')->nullable()->constrained('cities'); // Связь Many-To-One с моделью City
            $table->foreignId('intermediate_city_id')->nullable()->constrained('cities'); // Связь Many-To-One с моделью City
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
        Schema::table('stages', function (Blueprint $table) {
            //
        });
    }
};
