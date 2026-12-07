<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Registro;
use Exception;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class AdminOfController extends Controller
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
        if (Gate::denies('ver adminOf')) {
            return redirect()->route('bienvenidos.index')
                ->with('error', 'No tienes permisos para acceder a esta sección.');
        }

        $registros = Registro::orderByDesc('id')->get();
        return view('adminOf.index', compact('registros'));
    }

    /**
     * Mostrar detalles de un registro específico
     */
    public function show($id)
    {
        if (Gate::denies('show adminOf')) {
            return redirect()->route('bienvenidos.index')
                ->with('error', 'No tienes permisos para acceder a esta sección.');
        }

        $validId = $this->validateId($id);
        $registro = Registro::findOrFail($validId);
        $datos = is_array($registro->datos_especificos) ? $registro->datos_especificos : [];

        return view('adminOf.show', compact('registro', 'datos'));
    }

    /**
     * Mostrar formulario para editar un registro
     */
    public function edit($id)
    {
        if (Gate::denies('editar adminOf')) {
            return redirect()->route('bienvenidos.index')
                ->with('error', 'No tienes permisos para acceder a esta sección.');
        }

        $validId = $this->validateId($id);
        $registro = Registro::findOrFail($validId);
        $datos = is_array($registro->datos_especificos) ? $registro->datos_especificos : [];

        return view('adminOf.edit', compact('registro', 'datos'));
    }

    /**
     * Actualizar un registro
     */
    public function update(Request $request, $id)
    {
        if (Gate::denies('editar adminOf')) {
            return redirect()->route('bienvenidos.index')
                ->with('error', 'No tienes permisos para acceder a esta sección.');
        }

        $validId = $this->validateId($id);
        $registro = Registro::findOrFail($validId);

        $validated = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            'genero' => 'nullable|in:F,M',
            'nacionalidad' => 'nullable|in:V,E',
            'cedula' => 'required|string|max:20',
            'telefono' => 'nullable|string|max:20',
            'correo' => 'required|email|max:255',
            'edad' => 'required|integer|min:0|max:120',
            'fecha' => 'required|date',
            'estado' => 'required|string|max:100',
            'municipio' => 'required|string|max:100',
            'parroquia' => 'required|string|max:100',
            'comuna' => 'required|string|max:255',
            'estatus' => 'nullable|string|max:50',
            'ocupacion' => 'nullable|string|max:255',
            'otro_oficio' => 'nullable|string|max:255',
            'experiencia' => 'nullable|string|max:500',
            'certificacion' => 'nullable|string|max:255',
            'pilar_oficios' => 'nullable|string|max:255',
            'requerimiento_oficios' => 'nullable|string|max:500',
        ])->validate();

        try {
            $registro->nombre = $validated['nombre'];
            $registro->genero = $validated['genero'] ?? null;
            $registro->nacionalidad = $validated['nacionalidad'] ?? null;
            $registro->cedula = $validated['cedula'];
            $registro->telefono = $validated['telefono'] ?? null;
            $registro->correo = $validated['correo'];
            $registro->edad = $validated['edad'];
            $registro->fecha = $validated['fecha'];
            $registro->estado = $validated['estado'];
            $registro->municipio = $validated['municipio'];
            $registro->parroquia = $validated['parroquia'];
            $registro->comuna = $validated['comuna'];

            if (array_key_exists('estatus', $validated)) {
                $registro->estatus = $validated['estatus'];
            }

            $datosEspecificos = [
                'ocupacion' => $validated['ocupacion'] ?? null,
                'otro_oficio' => $validated['otro_oficio'] ?? null,
                'experiencia' => $validated['experiencia'] ?? null,
                'certificacion' => $validated['certificacion'] ?? null,
                'pilar_oficios' => $validated['pilar_oficios'] ?? null,
                'requerimiento_oficios' => $validated['requerimiento_oficios'] ?? null,
            ];

            $registro->datos_especificos = $datosEspecificos;
            $registro->save();

            return redirect()->route('adminOf.index')
                ->with('mensaje', 'Registro actualizado correctamente');
        } catch (Exception $e) {
            Log::error('Error al actualizar registro en AdminOfController:', ['id' => $validId, 'error' => $e->getMessage()]);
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
        if (Gate::denies('eliminar adminOf')) {
            return redirect()->route('bienvenidos.index')
                ->with('error', 'No tienes permisos para acceder a esta sección.');
        }

        $validId = $this->validateId($id);

        try {
            $registro = Registro::findOrFail($validId);
            $registro->delete();

            return redirect()->route('adminOf.index')
                ->with('mensaje', 'Registro eliminado correctamente');
        } catch (Exception $e) {
            Log::error('Error al eliminar registro en AdminOfController:', ['id' => $validId, 'error' => $e->getMessage()]);
            return redirect()->route('adminOf.index')
                ->with('error', 'Error al eliminar el registro');
        }
    }
}