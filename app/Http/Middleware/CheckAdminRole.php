<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckAdminRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        // revisamos si el usuario esta logueado y si su rol es 1 (admin)
        if (auth()->check() && auth()->user()->rol == 1) {
            // si es admin, dejalo pasar a la siguiente peticion
            return $next($request);
        }
        
        // si no es admin, lo regresamos al dashboard de usuario normal
        return redirect('/dashboard');
    }
}
