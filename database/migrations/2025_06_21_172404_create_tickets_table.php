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
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamp('closed')->nullable();
            $table->integer('priority')->default(1); // Например, 1 - низкий, 2 - средний, 3 - высокий
            $table->integer('status')->default(0); // Например, 0 - открытый, 1 - закрытый
            $table->integer('position')->default(0); // Позиция по умолчанию
            $table->boolean('is_hidden')->default(false); // Статус активности
            $table->boolean('cruser_id')->default(0); // id создавшего пользователя
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
