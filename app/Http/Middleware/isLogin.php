<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class isLogin
{
    //php artisan make:middleware isLogin
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user('sanctum');
        if(!$user){
            return response()->json([
                'result' => false,
                'message' => 'You must login first'
            ]);
        }
        return $next($request);
    }
}
