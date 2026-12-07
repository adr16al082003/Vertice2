<?php

namespace App\Http\Controllers;

use App\Models\EstructuraCosto;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Exception;

class CostoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    private function validateId($id): int
    {
        if (!is_numeric($id) || (int) $id <= 0 || (string) (int) $id !== (string) $id) {
            abort(404);
        }

        return (int) $id;
    }

    public function index()
    {
        if (Gate::denies('ver costos')) {
            return redirect()->route('bienvenidos.index')
                ->with('error', 'No tienes permisos para acceder a esta sección.');
        }

        try {
            $costos = EstructuraCosto::latest()->paginate(10);
            $totalCostos = EstructuraCosto::count();

            return view('costos.index', compact('costos', 'totalCostos'));
        } catch (Exception $e) {
            Log::error('Error en CostoController@index:', ['error' => $e->getMessage()]);
            return redirect()->route('bienvenidos.index')
                ->with('error', 'No se pudieron cargar las estructuras de costos.');
        }
    }

    public function show(string $id)
    {
        if (Gate::denies('ver costos')) {
            return redirect()->route('bienvenidos.index')
                ->with('error', 'No tienes permisos para acceder a esta sección.');
        }

        $validId = $this->validateId($id);
        $costo = EstructuraCosto::findOrFail($validId);
        return view('costos.show', compact('costo'));
    }

    public function destroy(string $id)
    {
        

        try {
            $validId = $this->validateId($id);
            $costo = EstructuraCosto::findOrFail($validId);
            $costo->delete();

            return redirect()->route('costos.index')
                ->with('mensaje', 'Estructura de costos eliminada correctamente.');
        } catch (Exception $e) {
            Log::error('Error en CostoController@destroy:', ['error' => $e->getMessage()]);
            return redirect()->route('costos.index')
                ->with('error', 'No se pudo eliminar la estructura de costos.');
        }
    }
}