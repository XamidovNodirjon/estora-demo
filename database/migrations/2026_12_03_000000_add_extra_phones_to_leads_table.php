<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * "phone" stays the main number; additional numbers of the same lead go here.
     */
    public function up(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->json('extra_phones')->nullable()->after('phone');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->dropColumn('extra_phones');
        });
    }
};
