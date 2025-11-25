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
        Schema::create('downloads', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('category', ['documentation', 'utility', 'driver'])->default('documentation');
            $table->string('file_path'); // storage path
            $table->string('file_name'); // original filename
            $table->bigInteger('file_size')->default(0); // in bytes
            $table->string('file_type')->nullable(); // mime type
            $table->string('version')->nullable(); // e.g., "1.0.0", "2.5.1"
            $table->date('release_date')->nullable();
            $table->foreignId('product_id')->nullable()->constrained()->onDelete('set null');
            $table->integer('download_count')->default(0);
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
        Schema::dropIfExists('downloads');
    }
};
