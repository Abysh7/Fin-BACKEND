<?php
// database/migrations/..._create_user_favorites_table.php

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
        // Esta tabla guardará la relación entre un usuario y una canción
        Schema::create('user_favorites', function (Blueprint $table) {
            $table->id();
            
            // (1) El ID del usuario que le dio "like"
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            
            // (2) El ID de la canción que recibió el "like"
            $table->foreignId('song_id')->constrained('songs')->onDelete('cascade');
            
            $table->timestamps();

            // (3) Restricción: Un usuario solo puede darle "like" a una canción UNA vez.
            $table->unique(['user_id', 'song_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_favorites');
    }
};