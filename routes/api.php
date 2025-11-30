<?php
// routes/api.php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SongController;
use App\Http\Controllers\FavoriteController; 
use App\Http\Controllers\PlaylistController; 
use App\Http\Controllers\UserController; // <-- Importamos UserController

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// --- Públicas ---
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/songs', [SongController::class, 'index']); 

// --- Protegidas ---

// Artista
Route::post('/songs', [SongController::class, 'store'])->middleware('role.artista');

// Usuario (Favoritos y Playlists)
Route::post('/favorites/toggle/{songId}', [FavoriteController::class, 'toggleFavorite']);
Route::get('/favorites', [FavoriteController::class, 'getUserFavorites']);
Route::get('/playlists', [PlaylistController::class, 'index']);
Route::post('/playlists', [PlaylistController::class, 'store']);
Route::get('/playlists/{playlistId}', [PlaylistController::class, 'show']);
Route::post('/playlists/{playlistId}/songs/{songId}', [PlaylistController::class, 'addSong']);
Route::delete('/playlists/{playlistId}/songs/{songId}', [PlaylistController::class, 'removeSong']);

// Perfil
Route::get('/perfil', [AuthController::class, 'perfil']);

// --- ADMINISTRADOR (Nuevas rutas) ---
Route::middleware(['role.admin'])->group(function () {
    Route::get('/admin/users', [UserController::class, 'index']);      // Ver usuarios
    Route::delete('/admin/users/{id}', [UserController::class, 'destroy']); // Borrar usuario
    Route::delete('/admin/songs/{id}', [SongController::class, 'destroy']); // Borrar canción
});