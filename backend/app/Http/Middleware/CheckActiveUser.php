<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckActiveUser
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();
        if ($user && !$user->is_active) {
            // auth()->logout(); // inutile en API Sanctum
            return response()->json(['message' => 'Compte désactivé.'], 403);
        }
        return $next($request);
    }
} 