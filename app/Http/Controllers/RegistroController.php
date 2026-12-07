<?php

namespace App\Http\Controllers;

use App\Models\Registro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Exception;

class RegistroController extends Controller
{
    public function index()
    {
        return view('registro.index');
    }
    
    public function store(Request $request)
    {
        // 1. Validación base (incluyendo género, nacionalidad y quitando edad de validación manual)
        $rules = [
            'nombre'              => 'required|string|max:255',
            'genero'              => 'required|in:F,M',
            'nacionalidad'        => 'required|in:V,E',
            'cedula'              => 'required|string',
            'telefono'            => 'nullable|string',
            'correo'              => 'required|email|max:255',
            'edad'                => 'nullable|integer|min:15|max:120', // Ahora nullable porque se calculará automáticamente
            'estado'              => 'required|string',
            'municipio'           => 'required|string',
            'parroquia'           => 'required|string',
            'comuna'              => 'required|string',
            'fecha'               => 'required|date|before_or_equal:today',
            'programa'            => 'required|string',
        ];

        // Validación condicional para el archivo (solo para mi_primera_chamba)
        if ($request->programa === 'MI PRIMERA CHAMBA') {
            $rules['sintesis_curricular'] = 'required|file|mimes:pdf,doc,docx|max:2048';
        }

        $validated = $request->validate($rules);

        // Calcular edad desde la fecha de nacimiento
        $fechaNacimiento = new \DateTime($validated['fecha']);
        $hoy = new \DateTime();
        $edadCalculada = $hoy->diff($fechaNacimiento)->y;
        
        // Reemplazar la edad con la calculada
        $validated['edad'] = $edadCalculada;

        $path = null;
        $registro = null;

        try {
            return DB::transaction(function () use ($request, $validated, &$path, &$registro) {
                
                // 2. Manejo del Archivo (solo si existe)
                if ($request->hasFile('sintesis_curricular')) {
                    $file = $request->file('sintesis_curricular');
                    $fileName = time() . '_' . preg_replace('/[^A-Za-z0-9\-]/', '', $request->cedula) . '.' . $file->getClientOriginalExtension();
                    $path = $file->storeAs('curriculos', $fileName, 'public');
                }

                // 3. Extraer datos adicionales (dinámicos)
                $excludeFields = array_keys($validated);
                $excludeFields[] = '_token';
                $excludeFields[] = 'sintesis_curricular';
                $excludeFields[] = 'estatus';
                
                $datosEspecificos = $request->except($excludeFields);

                // 4. Crear el registro con estatus 'inactivo' por defecto
                $registro = Registro::create([
                    'nombre' => $validated['nombre'],
                    'genero' => $validated['genero'],
                    'nacionalidad' => $validated['nacionalidad'],
                    'cedula' => $validated['cedula'],
                    'telefono' => $validated['telefono'] ?? null,
                    'correo' => $validated['correo'],
                    'edad' => $validated['edad'],
                    'estado' => $validated['estado'],
                    'municipio' => $validated['municipio'],
                    'parroquia' => $validated['parroquia'],
                    'comuna' => $validated['comuna'],
                    'fecha' => $validated['fecha'],
                    'programa' => $validated['programa'],
                    'sintesis_curricular' => $path,
                    'datos_especificos' => $datosEspecificos,
                    'estatus' => 'inactivo'
                ]);

                return redirect()
                    ->route('registro.success', ['id' => $registro->id])
                    ->with('success', '¡Registro procesado con éxito!');
            });

        } catch (Exception $e) {
            // 5. Cleanup: Si algo falló, borramos el archivo físico
            if ($path && Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }

            Log::error("Error crítico en RegistroController@store", [
                'mensaje' => $e->getMessage(),
                'cedula'  => $request->cedula ?? 'unknown',
                'ip'      => $request->ip()
            ]);

            return back()
                ->withInput()
                ->with('error', 'Ocurrió un Error. Por favor, intente nuevamente. Error: ' . $e->getMessage());
        }
    }

    public function success($id)
    {
        $usuario = Registro::findOrFail($id);
        return view('registro.success', compact('usuario'));
    }
}