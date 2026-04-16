<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();

        if (!$user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        if ($role === 'officer' && !($user instanceof \App\Models\User)) {
            return response()->json(['message' => 'Unauthorized. Officer access required.'], 403);
        }

        if ($role === 'applicant' && !($user instanceof \App\Models\Applicant)) {
            return response()->json(['message' => 'Unauthorized. Applicant access required.'], 403);
        }

        return $next($request);
    }
}
