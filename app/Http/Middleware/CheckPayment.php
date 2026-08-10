<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckPayment
{
    public function handle(Request $request, Closure $next)
    {
        // ─── Check if payment is enabled ──────────────────────────
        if (!env('PAYMENT_ENABLED', false)) {
            return $next($request);
        }

        // ─── Rest of the logic ────────────────────────────────────
        $user = Auth::user();


        if ($user && $user->paid) {
            return $next($request);
        }

        if ($request->route()->getName() === 'payment') {
            return $next($request);
        }

        return redirect()->route('payment')
            ->with('error', 'Please complete payment to access the system.');
    }
}