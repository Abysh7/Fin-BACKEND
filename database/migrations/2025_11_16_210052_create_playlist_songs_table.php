<?php
// database/migrations/..._create_playlist_songs_table.php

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
        // Esta tabla une las playlists y las canciones
        Schema::create('playlist_songs', function (Blueprint $table) {
            $table->id();

            // (El ID de la playlist)
            $table->foreignId('playlist_id')->constrained('playlists')->onDelete('cascade');
            
            // (El ID de la canción)
            $table->foreignId('song_id')->constrained('songs')->onDelete('cascade');

            $table->timestamps();

            // (Restricción: Una canción solo puede estar UNA vez en una playlist)
            $table->unique(['playlist_id', 'song_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('playlist_songs');
    }
};