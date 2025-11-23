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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->enum('category', ['pos', 'minipc', 'cctv', 'peripheral'])->default('pos');
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('image')->nullable(); // path to product image
            $table->string('price'); // e.g., "Rp 3.500.000"
            $table->json('specifications')->nullable(); // array of specs
            $table->json('features')->nullable(); // array of features
            $table->boolean('is_featured')->default(false);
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
        Schema::dropIfExists('products');
    }
};
