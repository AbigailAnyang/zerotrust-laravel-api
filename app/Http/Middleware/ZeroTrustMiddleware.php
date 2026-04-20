<?php

namespace App\Http\Middleware;


use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\LoginLog;

class ZeroTrustMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

    if ($user) {
        $currentIp = $request->ip();
        $currentDevice = $request->header('User-Agent');

        // Get last login
        $lastLogin = LoginLog::where('user_id', $user->id)
            ->latest()
            ->first();

        if ($lastLogin) {
            // Check if IP or device changed
            if ($lastLogin->ip_address !== $currentIp || $lastLogin->device !== $currentDevice) {
                return response()->json([
                    'message' => 'Suspicious activity detected. Access denied.'
                ], 403);
            }
        }
        }
        return $next($request);
    }
}
