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
        Schema::table('users', function (Blueprint $table) {
            // Add streak columns after existing columns
            $table->integer('current_streak')->default(0)->after('email');
            $table->integer('max_streak')->default(0)->after('current_streak');
            $table->integer('total_points')->default(0)->after('max_streak');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['current_streak', 'max_streak', 'total_points']);
        });
    }
};