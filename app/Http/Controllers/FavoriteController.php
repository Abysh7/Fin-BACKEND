<?php
// app/Http/Controllers/FavoriteController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Song; // Necesitamos el modelo Song
use App\Models\User; // Necesitamos el modelo User
use Illuminate\Support\Facades\DB; // Para interactuar con la tabla 'user_favorites'
use Exception; // Para manejo de errores
use Firebase\JWT\JWT; // Para decodificar el token
use Firebase\JWT\Key;

class FavoriteController extends Controller
{
    private $secret = 'clave_secreta_123';

    /**
     * Helper: Obtiene el ID del usuario desde el token.
     */
    private function getUserIdFromToken(Request $request)
    {
        $auth = $request->header('Authorization');
        if (!$auth) {
            throw new Exception('Token requerido');
        }
        $token = str_replace('Bearer ', '', $auth);
        $data = JWT::decode($token, new Key($this->secret, 'HS256'));
        return $data->sub; // 'sub' es el ID del usuario
    }

    /**
     * Alterna (like/unlike) una canción como favorita para el usuario logueado.
     */
    public function toggleFavorite(Request $request, $songId)
    {
        try {
            // (1) Obtenemos el ID del usuario logueado
            $userId = $this->getUserIdFromToken($request);
            
            // (2) Verificamos si la canción existe
            $song = Song::find($songId);
            if (!$song) {
                return response()->json(['error' => 'Canción no encontrada'], 404);
            }

            // (3) Buscamos en la tabla 'user_favorites'
            $favorite = DB::table('user_favorites')
                ->where('user_id', $userId)
                ->where('song_id', $songId)
                ->first();

            // (4) Lógica de "toggle"
            if ($favorite) {
                // (Si ya existe, lo borramos - UNLIKE)
                DB::table('user_favorites')->where('id', $favorite->id)->delete();
                return response()->json(['message' => 'Canción eliminada de favoritos']);
            
            } else {
                // (Si no existe, lo creamos - LIKE)
                DB::table('user_favorites')->insert([
                    'user_id' => $userId,
                    'song_id' => $songId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                return response()->json(['message' => 'Canción añadida a favoritos'], 201);
            }

        } catch (Exception $e) {
            // (Captura errores como "Token inválido" o "Token requerido")
            return response()->json(['error' => $e->getMessage()], 401);
        }
    }

    /**
     * Obtiene todas las canciones favoritas de un usuario.
     */
    public function getUserFavorites(Request $request)
    {
        try {
            // (1) Obtenemos el ID del usuario logueado
            $userId = $this->getUserIdFromToken($request);
            
            // (2) Buscamos en la DB
            $favoriteSongs = DB::table('user_favorites')
                ->join('songs', 'user_favorites.song_id', '=', 'songs.id') // (Unimos con la tabla 'songs')
                ->where('user_favorites.user_id', $userId) // (Solo de este usuario)
                ->select('songs.*') // (Seleccionamos toda la info de la canción)
                ->get();

            return response()->json($favoriteSongs);

        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 401);
        }
    }
}