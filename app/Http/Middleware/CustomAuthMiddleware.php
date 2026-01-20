<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CustomAuthMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!session('admin_id')) {
            return redirect('/admin/login')->with('error', 'Anda harus login terlebih dahulu!');
        }

        return $next($request);
    }
}
