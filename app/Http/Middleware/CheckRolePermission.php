<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class CheckRolePermission
{
    public function handle(Request $request, Closure $next, ...$permisos)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        foreach ($permisos as $permiso) {
            if (Gate::allows($permiso)) {
                return $next($request);
            }
        }

        return redirect()->route('bienvenidos.index')
            ->with('error', 'No tienes permisos para acceder a esta sección.');
    }
}