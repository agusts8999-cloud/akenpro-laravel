<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('icon')->nullable(); // emoji or image path
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->string('price_start')->nullable(); // e.g., "Rp 50.000" or "Mulai dari Rp 50.000"
            $table->json('features')->nullable(); // array of features
            $table->boolean('is_active')->default(true);
            $table->integer('order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
