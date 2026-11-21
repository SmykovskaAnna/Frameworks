<?php

namespace App\Http\Middleware;

use App\Support\Jwt;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class JwtAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();
        $user = $token ? Jwt::user($token) : null;
        if (!$user) return response()->json(['message' => 'Unauthorized'], 401);
        Auth::setUser($user);
        return $next($request);
    }
}
