<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerifiedMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (!Auth::user()->hasVerifiedEmail()) {
            return redirect()->route('verify.email')
                ->with('error', '⚠️ يرجى تأكيد بريدك الإلكتروني أولاً.');
        }

        return $next($request);
    }
}
