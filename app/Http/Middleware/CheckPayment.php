<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class CheckPayment
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        // ─── Super Admin bypass ──────────────────────────────────────
        if ($user && $user->role === 'super_admin') {
            return $next($request);
        }

        // ─── Admin bypass (optional) ──────────────────────────────────
        if ($user && $user->role === 'admin') {
            return $next($request);
        }

        // ─── Check if user has paid ──────────────────────────────────
        if ($user && !$user->paid) {
            // Allow access to payment page only
            if ($request->route()->getName() !== 'payment') {
                return redirect()->route('payment')
                    ->with('error', 'Please complete payment to access the system.');
            }
        }

        return $next($request);
    }
}