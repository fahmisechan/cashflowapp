<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureOnboardingCompleted
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        
        if ($user && (!$user->pendapatan_bulanan || !$user->status_pernikahan || $user->jumlah_tanggungan === null)) {
            return redirect()->route('onboarding');
        }

        return $next($request);
    }
}
