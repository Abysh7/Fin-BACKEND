<?php
// database/migrations/..._add_genre_and_cover_to_songs_table.php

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
        Schema::table('songs', function (Blueprint $table) {
            // (Añadimos 'genre' después de 'album')
            $table->string('genre')->nullable()->after('album');
            // (Añadimos 'cover_art_url' después de 'audio_url')
            $table->string('cover_art_url')->nullable()->after('audio_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('songs', function (Blueprint $table) {
            // (Esto es para poder revertir los cambios)
            $table->dropColumn('genre');
            $table->dropColumn('cover_art_url');
        });
    }
};