<?php

namespace App\Http\Middleware;

use Closure;

class EnsureActiveUser
{
    public function handle($request, Closure $next)
    {
        if (!auth()->user()->active) {
            auth()->logout();
            $request->session()->invalidate();
            return redirect()->route('admin.login');
        }
        return $next($request);
    }
}
