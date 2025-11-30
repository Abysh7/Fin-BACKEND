<?php
// app/Http/Middleware/CheckArtistRole.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
// (1) Importamos las herramientas de JWT
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Exception;

class CheckArtistRole
{
    // (2) Necesitamos la misma clave secreta
    private $secret = 'clave_secreta_123';

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // (3) Obtenemos el "token" del encabezado
        $auth = $request->header('Authorization');
        
        if (!$auth) {
            // (Rechazamos si no hay token)
            return response()->json(['error' => 'Token requerido'], 401);
        };

        $token = str_replace('Bearer ', '', $auth);

        try {
            // (4) Decodificamos el token para ver qué hay adentro
            $data = JWT::decode($token, new Key($this->secret, 'HS256'));

            // (5) ¡La lógica clave! Verificamos el ROL
            if ($data->role !== 'artista') {
                // (Rechazamos si no es un artista)
                return response()->json(['error' => 'Acceso denegado. Se requiere rol de artista.'], 403);
            }
            
            // (6) Si todo está bien, dejamos que la petición continúe
            return $next($request);

        } catch (Exception $e) {
            // (Rechazamos si el token es inválido o expiró)
            return response()->json(['error' => 'Token inválido o expirado'], 403);
        }
    }
}