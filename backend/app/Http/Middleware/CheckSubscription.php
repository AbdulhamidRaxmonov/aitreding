<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckSubscription
{
    public function handle(Request $request, Closure $next, string $feature = 'premium')
    {
        $user = $request->user();

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        if (!$user->isPremium()) {
            return response()->json([
                'success' => false,
                'message' => 'This feature requires a premium subscription.',
                'upgrade_required' => true,
            ], 403);
        }

        return $next($request);
    }
}
