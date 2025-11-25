<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->enum('main_category', ['hardware', 'software'])
                ->after('category')
                ->default('hardware');
        });

        // Update existing products based on their category
        DB::table('products')
            ->whereIn('category', ['pos', 'minipc', 'cctv', 'peripheral'])
            ->update(['main_category' => 'hardware']);

        DB::table('products')
            ->where('category', 'software')
            ->update(['main_category' => 'software']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('main_category');
        });
    }
};
