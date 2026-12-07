<?php

namespace App\Http\Controllers;

use App\Models\RegistrosInj;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Throwable;

class ReporteInjController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        if (Gate::denies('ver reportesInj') && Gate::denies('ver reportes')) {
            return redirect()->route('bienvenidos.index')
                ->with('error', 'No tienes permisos para acceder a esta sección.');
        }

        try {
            $totalProyectos = RegistrosInj::count();

            $conteoEstatus = RegistrosInj::select('estatus', DB::raw('count(*) as total'))
                ->groupBy('estatus')
                ->pluck('total', 'estatus')
                ->toArray();

            $conteoTipos = RegistrosInj::select('tipo', DB::raw('count(*) as total'))
                ->groupBy('tipo')
                ->pluck('total', 'tipo')
                ->toArray();

            return view('reporteInj.index', compact(
                'totalProyectos',
                'conteoEstatus',
                'conteoTipos'
            ));
        } catch (Throwable $e) {
            Log::error('Error en ReporteInjController@index', [
                'user_id' => Auth::id(),
                'error'   => $e->getMessage(),
            ]);

            return view('reporteInj.index', [
                'totalProyectos' => 0,
                'conteoEstatus'  => [],
                'conteoTipos'    => [],
                'error'          => 'No se pudieron cargar las estadísticas en este momento.',
            ]);
        }
    }
}