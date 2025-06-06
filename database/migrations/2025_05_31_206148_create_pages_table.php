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
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('nav_title')->nullable();
            $table->string('subtitle')->nullable();
            $table->string('canonical_link')->nullable();
            $table->string('slug')->unique();
            $table->text('teaser')->nullable();
            $table->text('bodytext')->nullable();
            $table->string('image')->nullable();
            $table->string('author')->nullable();
            $table->string('author_email')->nullable();
            $table->dateTime('datetime')->nullable();
            $table->integer('position')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
