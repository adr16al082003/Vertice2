<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Registro;
use Exception;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class AdminEmController extends Controller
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
        if (Gate::denies('ver adminEm')) {
            return redirect()->route('bienvenidos.index')
                ->with('error', 'No tienes permisos para acceder a esta sección.');
        }

        $registros = Registro::orderByDesc('id')->get();
        return view('adminEm.index', compact('registros'));
    }

    /**
     * Mostrar detalles de un registro específico
     */
    public function show($id)
    {
        if (Gate::denies('show adminEm')) {
            return redirect()->route('bienvenidos.index')
                ->with('error', 'No tienes permisos para acceder a esta sección.');
        }

        $validId = $this->validateId($id);
        $registro = Registro::findOrFail($validId);
        $datos = is_array($registro->datos_especificos) ? $registro->datos_especificos : [];

        return view('adminEm.show', compact('registro', 'datos'));
    }

    /**
     * Mostrar formulario para editar un registro
     */
    public function edit($id)
    {
        if (Gate::denies('editar adminEm')) {
            return redirect()->route('bienvenidos.index')
                ->with('error', 'No tienes permisos para acceder a esta sección.');
        }

        $validId = $this->validateId($id);
        $registro = Registro::findOrFail($validId);
        $datos = is_array($registro->datos_especificos) ? $registro->datos_especificos : [];

        return view('adminEm.edit', compact('registro', 'datos'));
    }

    /**
     * Actualizar un registro
     */
    public function update(Request $request, $id)
    {
        if (Gate::denies('editar adminEm')) {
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

        if ($registro->programa === 'EMPRENDER JUNTOS') {
            $rules = array_merge($rules, [
                'nombre_emprendimiento' => 'nullable|string|max:255',
                'actividad_economica' => 'nullable|string|max:255',
                'comercializacion' => 'nullable|string|max:255',
                'documentos' => 'nullable|array',
                'documentos.*' => 'string|max:255',
                'registrado_plataforma' => 'nullable|string|max:100',
                'pilar_emprender' => 'nullable|string|max:255',
                'requerimiento_emprender' => 'nullable|string|max:500',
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

            if ($registro->programa === 'EMPRENDER JUNTOS') {
                $datosEspecificos = [
                    'nombre_emprendimiento' => $validated['nombre_emprendimiento'] ?? null,
                    'actividad_economica' => $validated['actividad_economica'] ?? null,
                    'comercializacion' => $validated['comercializacion'] ?? null,
                    'documentos' => $validated['documentos'] ?? [],
                    'registrado_plataforma' => $validated['registrado_plataforma'] ?? null,
                    'pilar_emprender' => $validated['pilar_emprender'] ?? null,
                    'requerimiento_emprender' => $validated['requerimiento_emprender'] ?? null,
                ];
            }

            $registro->datos_especificos = $datosEspecificos;
            $registro->save();

            return redirect()->route('adminEm.index')
                ->with('mensaje', 'Registro actualizado correctamente');
        } catch (Exception $e) {
            Log::error('Error al actualizar registro en AdminEmController:', ['id' => $validId, 'error' => $e->getMessage()]);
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
        if (Gate::denies('eliminar adminEm')) {
            return redirect()->route('bienvenidos.index')
                ->with('error', 'No tienes permisos para acceder a esta sección.');
        }

        $validId = $this->validateId($id);

        try {
            $registro = Registro::findOrFail($validId);
            $registro->delete();

            return redirect()->route('adminEm.index')
                ->with('mensaje', 'Registro eliminado correctamente');
        } catch (Exception $e) {
            Log::error('Error al eliminar registro en AdminEmController:', ['id' => $validId, 'error' => $e->getMessage()]);
            return redirect()->route('adminEm.index')
                ->with('error', 'Error al eliminar el registro');
        }
    }
}