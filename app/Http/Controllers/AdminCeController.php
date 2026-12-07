<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Registro;
use Exception;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class AdminCeController extends Controller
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
        if (Gate::denies('ver adminCe')) {
            return redirect()->route('bienvenidos.index')
                ->with('error', 'No tienes permisos para acceder a esta sección.');
        }

        $registros = Registro::orderByDesc('id')->get();
        return view('adminCe.index', compact('registros'));
    }

    /**
     * Mostrar detalles de un registro específico
     */
    public function show($id)
    {
        if (Gate::denies('show adminCe')) {
            return redirect()->route('bienvenidos.index')
                ->with('error', 'No tienes permisos para acceder a esta sección.');
        }

        $validId = $this->validateId($id);
        $registro = Registro::findOrFail($validId);
        $datos = is_array($registro->datos_especificos) ? $registro->datos_especificos : [];

        return view('adminCe.show', compact('registro', 'datos'));
    }

    /**
     * Mostrar formulario para editar un registro
     */
    public function edit($id)
    {
        if (Gate::denies('editar adminCe')) {
            return redirect()->route('bienvenidos.index')
                ->with('error', 'No tienes permisos para acceder a esta sección.');
        }

        $validId = $this->validateId($id);
        $registro = Registro::findOrFail($validId);
        $datos = is_array($registro->datos_especificos) ? $registro->datos_especificos : [];

        return view('adminCe.edit', compact('registro', 'datos'));
    }

    /**
     * Actualizar un registro
     */
    public function update(Request $request, $id)
    {
        if (Gate::denies('editar adminCe')) {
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

        if ($registro->programa === 'CERTIFICATE JOVEN') {
            $rules = array_merge($rules, [
                'entidad_trabajo' => 'nullable|string|max:255',
                'cargo' => 'nullable|string|max:255',
                'anos_trabajando' => 'nullable|string|max:50',
                'certificacion_experiencia' => 'nullable|string|max:255',
                'requerimiento_certificate' => 'nullable|string|max:500',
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

            if ($registro->programa === 'CERTIFICATE JOVEN') {
                $datosEspecificos = [
                    'entidad_trabajo' => $validated['entidad_trabajo'] ?? null,
                    'cargo' => $validated['cargo'] ?? null,
                    'anos_trabajando' => $validated['anos_trabajando'] ?? null,
                    'certificacion_experiencia' => $validated['certificacion_experiencia'] ?? null,
                    'requerimiento_certificate' => $validated['requerimiento_certificate'] ?? null,
                ];
            }

            $registro->datos_especificos = $datosEspecificos;
            $registro->save();

            return redirect()->route('adminCe.index')
                ->with('mensaje', 'Registro actualizado correctamente');
        } catch (Exception $e) {
            Log::error('Error al actualizar registro en AdminCeController:', ['id' => $validId, 'error' => $e->getMessage()]);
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
        if (Gate::denies('eliminar adminCe')) {
            return redirect()->route('bienvenidos.index')
                ->with('error', 'No tienes permisos para acceder a esta sección.');
        }

        $validId = $this->validateId($id);

        try {
            $registro = Registro::findOrFail($validId);
            $registro->delete();

            return redirect()->route('adminCe.index')
                ->with('mensaje', 'Registro eliminado correctamente');
        } catch (Exception $e) {
            Log::error('Error al eliminar registro en AdminCeController:', ['id' => $validId, 'error' => $e->getMessage()]);
            return redirect()->route('adminCe.index')
                ->with('error', 'Error al eliminar el registro');
        }
    }
}