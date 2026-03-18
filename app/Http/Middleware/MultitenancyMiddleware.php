<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class MultitenancyMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user = Auth::user();

            if (!$user->business_id) {
                return response()->json([
                    'status'  => 'Error',
                    'message' => 'Unauthorized: business_id not found for user context.',
                ], 403);
            }
        }

        return $next($request);
    }
}
