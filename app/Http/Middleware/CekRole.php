<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekRole
{
    /**
     * Cek role user dari session('user_role') (isinya idrole, diisi saat login).
     * Pemakaian di route: ->middleware('role:1,2')
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $role = (string) session('user_role');
        if (in_array($role, $roles)) {
            return $next($request);
        }
        abort(403, 'Akses ditolak.');
    }
}
