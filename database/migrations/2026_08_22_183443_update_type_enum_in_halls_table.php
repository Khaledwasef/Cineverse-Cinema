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
        Schema::table('halls', function (Blueprint $table) {
            //
            $table->enum('type', ['2D', '3D', 'IMAX','premium', 'VIP', 'standard'])->default('standard')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('halls', function (Blueprint $table) {
            //\
            $table->enum('type', ['2D', '3D', 'IMAX', 'standard'])->default('standard')->change();
        });
    }
};
