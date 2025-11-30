<?php
// app/Models/Song.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Song extends Model
{
    use HasFactory;

    /**
     * Los atributos que se pueden asignar masivamente.
     *
     * @var array<int, string>
     */
    // --- ¡AQUÍ ESTÁ EL CAMBIO! ---
    protected $fillable = [
        'title',
        'artist',
        'album',
        'genre', // <-- AÑADIDO
        'audio_url',
        'cover_art_url', // <-- AÑADIDO
    ];
}