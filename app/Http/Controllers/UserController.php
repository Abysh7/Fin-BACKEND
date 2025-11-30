<?php
// app/Http/Controllers/UserController.php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Ver todos los usuarios
    public function index()
    {
        return response()->json(User::all());
    }

    // Eliminar un usuario
    public function destroy($id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json(['error' => 'Usuario no encontrado'], 404);
        }
        $user->delete(); // Esto borrará también sus playlists y likes en cascada
        return response()->json(['message' => 'Usuario eliminado correctamente']);
    }
}