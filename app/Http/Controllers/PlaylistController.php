<?php
// app/Http/Controllers/PlaylistController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Playlist;
use App\Models\Song;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Exception;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class PlaylistController extends Controller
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
     * 1. Obtiene todas las playlists del usuario logueado.
     */
    public function index(Request $request)
    {
        try {
            $userId = $this->getUserIdFromToken($request);
            $playlists = Playlist::where('user_id', $userId)->get();
            return response()->json($playlists);

        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 401);
        }
    }

    /**
     * 2. Crea una nueva playlist.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        try {
            $userId = $this->getUserIdFromToken($request);
            
            $playlist = Playlist::create([
                'name' => $request->name,
                'user_id' => $userId,
            ]);

            return response()->json($playlist, 201);

        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 401);
        }
    }

    /**
     * 3. Muestra una playlist específica y sus canciones.
     */
    public function show(Request $request, $playlistId)
    {
        try {
            $userId = $this->getUserIdFromToken($request);
            
            // Verificamos que la playlist exista y pertenezca al usuario
            $playlist = Playlist::where('id', $playlistId)
                                ->where('user_id', $userId)
                                ->first();

            if (!$playlist) {
                return response()->json(['error' => 'Playlist no encontrada o no te pertenece'], 404);
            }

            // Obtenemos las canciones de esa playlist
            $songs = DB::table('playlist_songs')
                ->join('songs', 'playlist_songs.song_id', '=', 'songs.id')
                ->where('playlist_songs.playlist_id', $playlistId)
                ->select('songs.*')
                ->get();

            return response()->json([
                'playlist' => $playlist,
                'songs' => $songs,
            ]);

        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 401);
        }
    }

    /**
     * 4. Añade una canción a una playlist.
     */
    public function addSong(Request $request, $playlistId, $songId)
    {
        try {
            $userId = $this->getUserIdFromToken($request);

            // Verificamos que la playlist pertenezca al usuario
            $playlist = Playlist::where('id', $playlistId)
                                ->where('user_id', $userId)
                                ->first();
            if (!$playlist) {
                return response()->json(['error' => 'Playlist no autorizada'], 403);
            }
            
            // Verificamos que la canción exista
            $song = Song::find($songId);
            if (!$song) {
                return response()->json(['error' => 'Canción no encontrada'], 404);
            }

            // Verificamos si la canción ya está en la playlist
            $exists = DB::table('playlist_songs')
                ->where('playlist_id', $playlistId)
                ->where('song_id', $songId)
                ->exists();
            
            if ($exists) {
                return response()->json(['error' => 'La canción ya está en la playlist'], 409); // 409 Conflict
            }

            // Añadimos la canción
            DB::table('playlist_songs')->insert([
                'playlist_id' => $playlistId,
                'song_id' => $songId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json(['message' => 'Canción añadida a la playlist'], 201);

        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 401);
        }
    }
    
    /**
     * 5. Quita una canción de una playlist.
     */
    public function removeSong(Request $request, $playlistId, $songId)
    {
        try {
            $userId = $this->getUserIdFromToken($request);

            // Verificamos que la playlist pertenezca al usuario
            $playlist = Playlist::where('id', $playlistId)
                                ->where('user_id', $userId)
                                ->first();
            if (!$playlist) {
                return response()->json(['error' => 'Playlist no autorizada'], 403);
            }

            // Buscamos y eliminamos la entrada
            $deleted = DB::table('playlist_songs')
                ->where('playlist_id', $playlistId)
                ->where('song_id', $songId)
                ->delete();

            if ($deleted) {
                return response()->json(['message' => 'Canción eliminada de la playlist']);
            } else {
                return response()->json(['error' => 'Canción no encontrada en esta playlist'], 404);
            }

        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 401);
        }
    }
}