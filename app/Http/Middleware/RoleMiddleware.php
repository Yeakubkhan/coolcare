<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // ১. ইউজার লগইন করা না থাকলে লগইন পেজে পাঠিয়ে দেবে
        if (!Auth::check()) {
            return redirect('/login');
        }

        // ২. লগইন করা ইউজারের রোলের নাম বের করবে
        // (আপনার User মডেলে 'role' রিলেশন থাকলে এভাবেই কাজ করবে)
        $userRole = Auth::user()->role->role_name ?? null;

        // ৩. Super Admin হলে কোনো বাধা ছাড়াই সব জায়গায় ঢুকতে দেবে
        if ($userRole === 'Super Admin') {
            return $next($request);
        }

        // ৪. বাকিদের ক্ষেত্রে রাউটে দেওয়া রোলের সাথে মিললে ঢুকতে দেবে
        if (in_array($userRole, $roles)) {
            return $next($request);
        }

        // ৫. অনুমতি না থাকলে এরর দেখাবে
        abort(403, 'আপনার এই পেজে ঢোকার অনুমতি নেই।');
    }
}
