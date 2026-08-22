<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Middleware ini memastikan hanya user dengan role 'admin'
     * yang bisa mengakses halaman tertentu (misal: kelola jenis sampah).
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || ! $request->user()->isAdmin()) {
            abort(403, 'Akses ditolak. Halaman ini khusus untuk admin.');
        }

        return $next($request);
    }
}
