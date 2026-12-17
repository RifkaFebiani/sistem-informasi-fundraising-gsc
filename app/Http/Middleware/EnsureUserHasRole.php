<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (! in_array($user->role, $roles, true)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Akses ditolak. Anda tidak memiliki izin untuk fitur ini.'
                ], 403);
            }

            if ($user->role === 'donor') {
                return redirect()->route('donor.dashboard')
                    ->with('warning', 'Akses ditolak. Halaman tersebut khusus untuk pengurus yayasan.');
            }

            return redirect()->route('admin.dashboard')
                ->with('warning', 'Akses ditolak. Fitur tersebut khusus untuk peran: ' . implode(', ', array_map(fn($r) => $r === 'admin' ? 'Administrator' : 'Bendahara', $roles)) . '.');
        }

        return $next($request);
    }
}

