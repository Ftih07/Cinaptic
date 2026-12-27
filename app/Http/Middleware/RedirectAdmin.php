<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user() && $request->user()->role === 'admin') {
            // Inertia tidak bisa mengikuti pengalihan ke panel, karena panel bukan halaman Inertia
            if ($request->wantsJson() || $request->header('X-Inertia')) {
                abort(403, 'Admin tidak diizinkan mengakses halaman ini.');
            }

            return redirect('/admin');
        }

        return $next($request);
    }
}
