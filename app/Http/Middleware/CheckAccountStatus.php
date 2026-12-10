<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAccountStatus
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.',
            ], 401);
        }

        if ($user->status !== 'active') {
            // Revoke all existing access tokens
            $user->tokens()->delete();

            return response()->json([
                'success' => false,
                'message' => 'Your account has been suspended or banned.',
                'status' => $user->status,
            ], 403);
        }

        return $next($request);
    }
}
