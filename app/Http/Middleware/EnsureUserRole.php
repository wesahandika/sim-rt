<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            abort(403, 'Akses ditolak.');
        }

        $effectiveLevel = $user->effectiveAccessLevel();
        $allowed = in_array($user->role, $roles, true) || in_array($effectiveLevel, $roles, true);

        if (! $allowed) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Anda tidak memiliki hak akses untuk tindakan ini.',
                ], 403);
            }

            abort(403, 'Akses ditolak. Fitur ini khusus untuk role yang berwenang.');
        }

        return $next($request);
    }
}
