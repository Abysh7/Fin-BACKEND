<?php
// app/Http/Middleware/CheckAdminRole.php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Exception;

class CheckAdminRole
{
    private $secret = 'clave_secreta_123';

    public function handle(Request $request, Closure $next): Response
    {
        $auth = $request->header('Authorization');
        if (!$auth) {
            return response()->json(['error' => 'Token requerido'], 401);
        };

        $token = str_replace('Bearer ', '', $auth);

        try {
            $data = JWT::decode($token, new Key($this->secret, 'HS256'));

            // --- VERIFICACIÓN DE ADMIN ---
            if ($data->role !== 'admin') {
                return response()->json(['error' => 'Acceso denegado. Se requiere rol de administrador.'], 403);
            }
            
            return $next($request);

        } catch (Exception $e) {
            return response()->json(['error' => 'Token inválido'], 403);
        }
    }
}