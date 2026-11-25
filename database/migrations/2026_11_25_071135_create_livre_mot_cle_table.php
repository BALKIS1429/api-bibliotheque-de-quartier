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
        Schema::create('livre_mot_cle', function (Blueprint $table) {
            $table->id();
            $table->foreignId('livre_id')->constrained()->cascadeOnDelete();
            $table->foreignId('mot_cle_id')->constrained('mot_cles')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['livre_id', 'mot_cle_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('livre_mot_cle');
    }
};
