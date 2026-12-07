<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Registro;
use Exception;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class AdminPrController extends Controller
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
        if (Gate::denies('ver adminPr')) {
            return redirect()->route('bienvenidos.index')
                ->with('error', 'No tienes permisos para acceder a esta sección.');
        }

        $registros = Registro::orderByDesc('id')->get();
        return view('adminPr.index', compact('registros'));
    }

    /**
     * Mostrar detalles de un registro específico
     */
    public function show($id)
    {
        if (Gate::denies('show adminPr')) {
            return redirect()->route('bienvenidos.index')
                ->with('error', 'No tienes permisos para acceder a esta sección.');
        }

        $validId = $this->validateId($id);
        $registro = Registro::findOrFail($validId);
        $datos = is_array($registro->datos_especificos) ? $registro->datos_especificos : [];

        return view('adminPr.show', compact('registro', 'datos'));
    }

    /**
     * Mostrar formulario para editar un registro
     */
    public function edit($id)
    {
        if (Gate::denies('editar adminPr')) {
            return redirect()->route('bienvenidos.index')
                ->with('error', 'No tienes permisos para acceder a esta sección.');
        }

        $validId = $this->validateId($id);
        $registro = Registro::findOrFail($validId);
        $datos = is_array($registro->datos_especificos) ? $registro->datos_especificos : [];

        return view('adminPr.edit', compact('registro', 'datos'));
    }

    /**
     * Actualizar un registro
     */
    public function update(Request $request, $id)
    {
        if (Gate::denies('editar adminPr')) {
            return redirect()->route('bienvenidos.index')
                ->with('error', 'No tienes permisos para acceder a esta sección.');
        }

        $validId = $this->validateId($id);
        $registro = Registro::findOrFail($validId);

        $rules = [
            'nombre' => 'required|string|max:255',
            'genero' => 'required|in:F,M',
            'nacionalidad' => 'required|in:V,E',
            'cedula' => 'required|string|max:20',
            'telefono' => 'nullable|string|max:20',
            'correo' => 'required|email|max:255',
            'edad' => 'required|integer|min:0|max:120',
            'estado' => 'required|string|max:100',
            'municipio' => 'required|string|max:100',
            'parroquia' => 'required|string|max:100',
            'comuna' => 'required|string|max:255',
            'fecha' => 'required|date',
            'estatus' => 'nullable|string|max:50',
        ];

        if ($registro->programa === 'CONUCO JOVEN') {
            $rules = array_merge($rules, [
                'nombre_unidad' => 'nullable|string|max:255',
                'tenencia_tierra' => 'nullable|string|max:255',
                'hectareas' => 'nullable|string|max:50',
                'vocacion' => 'nullable|string|max:255',
                'cantidad_personas' => 'nullable|string|max:50',
                'rubros' => 'nullable|string|max:500',
                'cantidad_produccion' => 'nullable|string|max:100',
                'tiene_proyecto' => 'nullable|string|max:100',
                'pilar_acompanamiento' => 'nullable|string|max:255',
                'requerimiento' => 'nullable|string|max:500',
            ]);
        }

        $validated = Validator::make($request->all(), $rules)->validate();

        try {
            $registro->nombre = $validated['nombre'];
            $registro->genero = $validated['genero'];
            $registro->nacionalidad = $validated['nacionalidad'];
            $registro->cedula = $validated['cedula'];
            $registro->telefono = $validated['telefono'] ?? null;
            $registro->correo = $validated['correo'];
            $registro->edad = $validated['edad'];
            $registro->estado = $validated['estado'];
            $registro->municipio = $validated['municipio'];
            $registro->parroquia = $validated['parroquia'];
            $registro->comuna = $validated['comuna'];
            $registro->fecha = $validated['fecha'];

            if (array_key_exists('estatus', $validated)) {
                $registro->estatus = $validated['estatus'];
            }

            $datosEspecificos = [];

            if ($registro->programa === 'CONUCO JOVEN') {
                $datosEspecificos = [
                    'nombre_unidad' => $validated['nombre_unidad'] ?? null,
                    'tenencia_tierra' => $validated['tenencia_tierra'] ?? null,
                    'hectareas' => $validated['hectareas'] ?? null,
                    'vocacion' => $validated['vocacion'] ?? null,
                    'cantidad_personas' => $validated['cantidad_personas'] ?? null,
                    'rubros' => $validated['rubros'] ?? null,
                    'cantidad_produccion' => $validated['cantidad_produccion'] ?? null,
                    'tiene_proyecto' => $validated['tiene_proyecto'] ?? null,
                    'pilar_acompanamiento' => $validated['pilar_acompanamiento'] ?? null,
                    'requerimiento' => $validated['requerimiento'] ?? null,
                ];
            }

            $registro->datos_especificos = $datosEspecificos;
            $registro->save();

            return redirect()->route('adminPr.index')
                ->with('mensaje', 'Registro actualizado correctamente');
        } catch (Exception $e) {
            Log::error('Error al actualizar registro en AdminPrController:', ['id' => $validId, 'error' => $e->getMessage()]);
            return redirect()->back()
                ->with('error', 'Error al actualizar el registro. Intente nuevamente.')
                ->withInput();
        }
    }

    /**
     * Eliminar un registro
     */
    public function destroy($id)
    {
        if (Gate::denies('eliminar adminPr')) {
            return redirect()->route('bienvenidos.index')
                ->with('error', 'No tienes permisos para acceder a esta sección.');
        }

        $validId = $this->validateId($id);

        try {
            $registro = Registro::findOrFail($validId);
            $registro->delete();

            return redirect()->route('adminPr.index')
                ->with('mensaje', 'Registro eliminado correctamente');
        } catch (Exception $e) {
            Log::error('Error al eliminar registro en AdminPrController:', ['id' => $validId, 'error' => $e->getMessage()]);
            return redirect()->route('adminPr.index')
                ->with('error', 'Error al eliminar el registro');
        }
    }
}