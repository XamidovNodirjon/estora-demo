<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Nullable: simple-mode leads and existing leads have no location/category.
     */
    public function up(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->foreignId('region_id')->nullable()->after('description')->constrained('regions')->nullOnDelete();
            $table->foreignId('city_id')->nullable()->after('region_id')->constrained('cities')->nullOnDelete();
            $table->foreignId('category_id')->nullable()->after('city_id')->constrained('categories')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->dropConstrainedForeignId('category_id');
            $table->dropConstrainedForeignId('city_id');
            $table->dropConstrainedForeignId('region_id');
        });
    }
};
