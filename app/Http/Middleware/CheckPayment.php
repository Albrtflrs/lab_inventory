<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckPayment
{
    public function handle(Request $request, Closure $next)
    {
        // ─── Check if payment block is enabled ──────────────────────
        if (!env('PAYMENT_BLOCK_ENABLED', false)) {
            return $next($request);
        }

        $user = Auth::user();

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