<?php

namespace App\Http\Middleware;

use Closure;

class AdminOnly
{
    public function handle($request, Closure $next)
    {
        abort_unless(auth()->check() && auth()->user()->active && auth()->user()->role === 'Administrator', 403);
        return $next($request);
    }
}
