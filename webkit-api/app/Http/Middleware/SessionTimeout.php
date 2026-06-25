<?php

namespace App\Http\Middleware;

use App\Models\Session;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SessionTimeout
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json([
                'success' => false,
                'error_code' => 'AUTH_TOKEN_INVALID',
                'error_message' => 'No authentication token provided.',
            ], 401);
        }

        $tokenHash = hash('sha256', $token);
        $session = Session::where('token_hash', $tokenHash)
            ->where('is_active', true)
            ->first();

        if (!$session) {
            return response()->json([
                'success' => false,
                'error_code' => 'AUTH_TOKEN_INVALID',
                'error_message' => 'Invalid or expired token.',
            ], 401);
        }

        $timeoutMinutes = config('session.timeout_minutes', 15);

        if ($session->last_activity->diffInMinutes(now()) > $timeoutMinutes) {
            $session->update(['is_active' => false]);

            return response()->json([
                'success' => false,
                'error_code' => 'AUTH_SESSION_EXPIRED',
                'error_message' => 'Session expired due to inactivity.',
            ], 401);
        }

        // Refresh session activity
        $session->update(['last_activity' => now()]);

        // Attach employee and session to request
        $request->attributes->set('session_id', $session->session_id);
        $request->setUserResolver(fn () => $session->employee);

        return $next($request);
    }
}
