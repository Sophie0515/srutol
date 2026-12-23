<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsOwner
{
    // Only let the portfolio owner continue
    public function handle(Request $request, Closure $next): Response
    {
        // If the signed-in user is NOT the owner, show "403 Forbidden"
        if (! $request->user() || ! $request->user()->is_owner) {
            abort(403, 'Only the portfolio owner can open this page.');
        }

        // The user is the owner, so continue to the page
        return $next($request);
    }
}
