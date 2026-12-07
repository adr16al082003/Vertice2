<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class CheckSessionExpiry
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $lastActivity = Session::get('lastActivityTime');
            $sessionLifetime = config('session.lifetime') * 60; // Convertir minutos a segundos
            
            if ($lastActivity && (time() - $lastActivity > $sessionLifetime)) {
                Auth::logout();
                Session::flush();
                
                return redirect('/login')->with('message', 'Tu sesión ha expirado por inactividad. Por favor, inicia sesión nuevamente.');
            }
            
            // Actualizar el tiempo de última actividad
            Session::put('lastActivityTime', time());
        }
        
        return $next($request);
    }
}