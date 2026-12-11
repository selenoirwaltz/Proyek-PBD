<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CekLogin
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->session()->has('auth')) {
            return redirect()->guest(route('login'));
        }
        return $next($request);
    }
}
