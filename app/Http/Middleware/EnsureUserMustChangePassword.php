<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserMustChangePassword
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (
            $request->user()->password_change_required
            && ! $request->routeIs('password.first-login.*')
        ) {
            return redirect()->route('password.first-login.edit');
        }

        return $next($request);
    }
}
