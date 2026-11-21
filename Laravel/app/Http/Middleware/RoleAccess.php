<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleAccess
{
    public function handle(Request $request, Closure $next, string $minimumRole): Response
    {
        $levels = ['Client' => 1, 'Manager' => 2, 'Admin' => 3];
        $role = $request->user()?->role;
        if (!isset($levels[$role], $levels[$minimumRole]) || $levels[$role] < $levels[$minimumRole]) {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        return $next($request);
    }
}
