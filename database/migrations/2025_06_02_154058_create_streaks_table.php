<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('streaks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('group_id')->nullable()->constrained()->onDelete('cascade');
            $table->enum('type', ['todo', 'note']); // Jenis aktivitas
            $table->string('description'); // Deskripsi aktivitas
            $table->integer('points')->default(1); // Poin yang didapat
            $table->date('earned_date'); // Tanggal mendapat streak
            $table->timestamps();
            
            $table->index(['user_id', 'earned_date']);
            $table->index(['group_id', 'earned_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('streaks');
    }
};