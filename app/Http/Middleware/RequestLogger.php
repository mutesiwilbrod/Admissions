<?php

namespace App\Http\Middleware;

use App\Models\AuditLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequestLogger
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        try {
            $user = $request->user();
            AuditLog::create([
                'action'     => $request->method() . ' ' . $request->path(),
                'user_id'    => $user?->id,
                'user_type'  => $user ? get_class($user) : null,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'new_values' => ['status_code' => $response->getStatusCode()],
            ]);
        } catch (\Throwable $e) {
            // Do not fail the request on logging errors
        }

        return $response;
    }
}
