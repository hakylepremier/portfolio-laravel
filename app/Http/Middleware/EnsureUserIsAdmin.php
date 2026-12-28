<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * Hide the page from everyone except the admin.
     */
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user()?->hasRole('Super Admin'), 404);

        return $next($request);
    }
}
