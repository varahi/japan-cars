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
        Schema::table('categories', function (Blueprint $table) {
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
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn(['position', 'is_active']);
            $table->dropColumn(['position', 'is_hidden']);
            $table->dropColumn(['position', 'cruser_id']);
        });
    }
};
