<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ModeratorMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check() && (auth()->user()->role === 'moderator' || auth()->user()->role === 'admin')) {
            return $next($request);
        }

        abort(403, 'Je hebt geen toegang tot deze pagina.');
    }
}
