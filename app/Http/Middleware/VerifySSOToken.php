<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class VerifySSOToken
{
    public function handle(Request $request, Closure $next)
    {
        
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json([
                'success' => false,
                'message' => 'Token manquant. Veuillez vous connecter.',
            ], 401);
        }

        return $next($request);
    }
}