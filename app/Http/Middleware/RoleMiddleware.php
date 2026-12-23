<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Allow the request only for the named roles.
     * Super Admin can access everything; routes that must stay
     * Super-Admin-only (e.g. trash/restore) list only "Super Admin",
     * so Admin is still blocked there.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        if ($user->isSuperAdmin()) {
            return $next($request);
        }

        if ($user->role_name !== null && in_array($user->role_name, $roles, true)) {
            return $next($request);
        }

        abort(403, 'আপনার এই পেজে ঢোকার অনুমতি নেই।');
    }
}
