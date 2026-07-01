<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Not logged in → go to login page
        if (! auth()->check()) {
            return redirect()->route('login');
        }

        // Logged in but not a super_admin → show 403 Forbidden
        // We use isAdmin() from the User model so the role check is in one place
        if (! auth()->user()->isAdmin()) {
            abort(403, 'You do not have permission to access the admin panel.');
        }

        return $next($request);
    }
}
