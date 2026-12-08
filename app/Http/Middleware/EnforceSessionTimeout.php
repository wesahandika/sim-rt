<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnforceSessionTimeout
{
    /**
     * Batas waktu idle maksimal (30 menit = 1800 detik).
     */
    public const IDLE_TIMEOUT_SECONDS = 1800;

    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $lastActivity = (int) $request->session()->get('last_activity_timestamp', 0);
            $now = now()->timestamp;

            if ($lastActivity > 0 && ($now - $lastActivity) > self::IDLE_TIMEOUT_SECONDS) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Sesi berakhir karena tidak aktif selama 30 menit.',
                    ], 401);
                }

                return redirect()
                    ->route('login')
                    ->withErrors([
                        'email' => 'Sesi Anda telah berakhir otomatis karena tidak ada aktivitas selama 30 menit. Silakan login kembali.',
                    ]);
            }

            $request->session()->put('last_activity_timestamp', $now);
        }

        return $next($request);
    }
}
