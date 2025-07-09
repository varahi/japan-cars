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
        Schema::table('feedback', function (Blueprint $table) {
            $table->text('car')->nullable();
            $table->text('car_type')->nullable();
            $table->text('delivery_direction')->nullable();
            $table->text('price')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('feedback', function (Blueprint $table) {
            $table->dropColumn(['car']);
            $table->dropColumn(['car_type']);
            $table->dropColumn(['delivery_direction']);
            $table->dropColumn(['price']);
        });
    }
};
