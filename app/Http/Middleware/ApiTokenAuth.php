<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Admin;

class ApiTokenAuth
{
    public function handle(Request $request, Closure $next)
    {
        $token = $request->bearerToken();

        if (!$token || !Admin::where('api_token', $token)->exists()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Unauthorized. Token tidak valid.'
            ], 401);
        }

        return $next($request);
    }
}