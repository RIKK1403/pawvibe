<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * Pemakaian: EnsureRole::class . ':admin' atau ':user,dokter'
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            abort(401);
        }

        if (! in_array($user->role, $roles, true)) {
            if ($request->expectsJson()) {
                abort(403, 'Anda tidak memiliki akses.');
            }

            // Arahkan ke halaman yang sesuai dengan peran masing-masing
            return redirect($user->role === 'admin' ? route('admin.index') : route('home'))
                ->with('status', 'Anda tidak memiliki akses ke halaman tersebut.');
        }

        return $next($request);
    }
}
