<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UserMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user() || $request->user()->role !== 'user') {
            return response()->json([
                'success' => false,
                'message' => 'Access denied. User permission required.',
            ], 403);
        }

        return $next($request);
    }
}