<?php
// app/Http/Controllers/SongController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Song; // (1) Importamos el modelo Song
use Illuminate\Support\Facades\Validator; // (2) Importamos el Validador

class SongController extends Controller
{
    /**
     * Muestra una lista de todas las canciones.
     */
    public function index()
    {
        // (3) Obtenemos todas las canciones de la base de datos
        $songs = Song::all();
        // (4) Las devolvemos como JSON
        return response()->json($songs);
    }

    /**
     * Almacena una nueva canción en la base de datos.
     */
    public function store(Request $request)
    {
        // (5) Validamos los datos que llegan del frontend
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'artist' => 'required|string|max:255',
            'album' => 'nullable|string|max:255',
            'audio_url' => 'required|string|url', // (¡Importante! Debe ser una URL válida)
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        // (6) Creamos la canción si la validación pasa
        $song = Song::create($request->all());

        // (7) Devolvemos la canción creada y un estado 201 (Created)
        return response()->json($song, 201);
    }
    
    public function destroy($id)
    {
        $song = Song::find($id);
        if (!$song) {
            return response()->json(['error' => 'Canción no encontrada'], 404);
        }
        
        $song->delete();
        return response()->json(['message' => 'Canción eliminada correctamente']);
    }
}