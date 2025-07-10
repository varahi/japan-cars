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
        Schema::table('cars', function (Blueprint $table) {
            $table->string('sbkts')->nullable();
            $table->string('epts')->nullable();
            $table->string('ship')->nullable();
            $table->string('invoice')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cars', function (Blueprint $table) {
            $table->dropColumn(['sbkts']);
            $table->dropColumn(['epts']);
            $table->dropColumn(['ship']);
            $table->dropColumn(['invoice']);
        });
    }
};
