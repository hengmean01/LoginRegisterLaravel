<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class isAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user('sanctum');
        if($user->role_id !== 2){
            return response()->json([
                'result' => false,
                'message' => 'Admin only'
            ]);
        }
        return $next($request);
    }
}
