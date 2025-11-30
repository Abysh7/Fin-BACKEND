<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Exception;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    private $secret = 'clave_secreta_123';

    // (Esta es la función 'login' ACTUALIZADA)
    public function login(Request $request)
    {
        $email = $request->input('email');
        $password = $request->input('password');

        $user = User::where('email', $email)->first();

        if ($user && Hash::check($password, $user->password)) {
            
            // --- ¡Aquí está el cambio! ---
            $payload = [
                'sub' => $user->id,
                'name' => $user->name,
                'role' => $user->role, // <-- (1) AÑADIMOS EL ROL
                'iat' => time(),
                'exp' => time() + 3600 
            ];
            // --- Fin del cambio ---

            $token = JWT::encode($payload, $this->secret, 'HS256');
            return response()->json(['token' => $token]);
        }

        return response()->json(['error' => 'Credenciales inválidas'], 401);
    }

    // (Tu función 'perfil')
    public function perfil(Request $request)
    {
        $auth = $request->header('Authorization');
        if (!$auth) {
            return response()->json(['error' => 'Token requerido'], 401);
        };
        $token = str_replace('Bearer ', '', $auth);
        try {
            $data = JWT::decode($token, new Key($this->secret, 'HS256'));
            return response()->json(['perfil' => $data]);
        } catch (Exception $e) {
            return response()->json(['error' => 'Token inválido o expirado'], 403);
        }
    }
    
    // (Tu función 'register')
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), 
        ]);

        return response()->json([
            'message' => 'Usuario registrado exitosamente!',
            'user' => $user
        ], 201);
    }
}