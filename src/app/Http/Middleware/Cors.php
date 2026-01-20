<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class Cors
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        $response->headers->set('Access-Control-Allow-Origin', '*');
        $response->headers->set('Access-Control-Allow-Methods', 'GET, POST, PUT, PATCH, DELETE, OPTIONS');
        $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, Authorization');

        return $response;
    }
    // public function handle(Request $request, Closure $next)
    // {
    //     if ($request->getMethod() === "OPTIONS") {
    //         return response()->json('OK', 200, [
    //             'Access-Control-Allow-Origin' => 'http://localhost:5173',
    //             'Access-Control-Allow-Methods' => 'GET, POST, PUT, PATCH, DELETE, OPTIONS',
    //             'Access-Control-Allow-Headers' => 'Content-Type, Authorization',
    //         ]);
    //     }
    
    //     $response = $next($request);
    
    //     $response->headers->set('Access-Control-Allow-Origin', 'http://localhost:5173');
    //     $response->headers->set('Access-Control-Allow-Methods', 'GET, POST, PUT, PATCH, DELETE, OPTIONS');
    //     $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, Authorization');
    
    //     return $response;
    // }
}
