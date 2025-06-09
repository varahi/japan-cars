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
            $table->date('date')->nullable();
            $table->foreignId('departure_city_id')->nullable()->constrained('cities'); // Связь Many-To-One с моделью City
            $table->foreignId('arrival_city_id')->nullable()->constrained('cities'); // Связь Many-To-One с моделью City
            $table->foreignId('intermediate_city_id')->nullable()->constrained('cities'); // Связь Many-To-One с моделью City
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
