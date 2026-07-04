<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Verificamos si el usuario está autenticado y si su rol es 'admin'
        if (Auth::check()) {
            if (Auth::user()->role == 'admin') {
                // Si el rol es 'admin', deja que la solicitud continúe
                return $next($request);
            }
        }
    
        // Si no está autenticado o no tiene el rol 'admin', redirige a la raíz
        return redirect()->to('/');
    }

}