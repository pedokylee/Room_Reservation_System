<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ObserverMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check() || (!Auth::user()->isObserver() && !Auth::user()->isAdmin())) {
            abort(403, 'Unauthorized access.');
        }
        
        return $next($request);
    }
}