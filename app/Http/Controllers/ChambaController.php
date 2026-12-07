<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Chamba;
use Illuminate\Support\Facades\Validator;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Exception;

class ChambaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        if (Gate::denies('ver chamba')) {
            return redirect()->route('bienvenidos.index')->with('error', 'No tienes permiso a esta sección');
        }

        return view('chamba.index');
    }

    public function save(Request $request)
    {
        if (Gate::denies('crear chamba') && Gate::denies('editar chamba')) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permiso para realizar esta acción.'
            ], 403);
        }

        $validador = Validator::make($request->all(), [
            'state_id' => 'required|string|max:50',
            'cantidad' => 'nullable|string|max:50',
            'cantidad_A' => 'nullable|string|max:50',
            'area_chamba' => 'nullable|array',
            'area_chamba.*' => 'string|max:255',
            'descripcion' => 'nullable|string|max:1000',
        ]);

        if ($validador->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validador->errors(),
                'message' => 'Error de validación',
            ], 422);
        }

        $validated = $validador->validated();

        try {
            $areaJson = json_encode($validated['area_chamba'] ?? [], JSON_UNESCAPED_UNICODE);

            $chamba = Chamba::updateOrCreate(
                ['state_id' => $validated['state_id']],
                [
                    'cantidad' => $validated['cantidad'] ?? null,
                    'cantidad_A' => $validated['cantidad_A'] ?? null,
                    'area_chamba' => $areaJson,
                    'descripcion' => $validated['descripcion'] ?? null,
                ]
            );

            return response()->json([
                'success' => true,
                'message' => 'Datos guardados correctamente',
                'data' => $chamba,
            ]);
        } catch (Exception $e) {
            Log::error('Error al guardar datos en ChambaController:', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar los datos.'
            ], 500);
        }
    }

    public function getData()
    {
        if (Gate::denies('ver chamba')) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permiso para realizar esta acción.'
            ], 403);
        }

        try {
            $chamba = Chamba::select('id', 'state_id', 'cantidad', 'cantidad_A', 'area_chamba', 'descripcion')->get();

            $data = $chamba->map(function ($item) {
                $areas = $item->area_chamba ? json_decode($item->area_chamba, true) : [];
                return [
                    'id' => $item->id,
                    'state_id' => $item->state_id,
                    'cantidad' => $item->cantidad,
                    'cantidad_A' => $item->cantidad_A,
                    'area_chamba' => is_array($areas) ? $areas : [],
                    'descripcion' => $item->descripcion,
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $data,
            ]);
        } catch (Exception $e) {
            Log::error('Error en getData Chamba:', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener datos.'
            ], 500);
        }
    }

    public function getByState($state_id)
    {
        if (Gate::denies('ver chamba')) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permiso para realizar esta acción.'
            ], 403);
        }

        if (!is_string($state_id) || $state_id === '' || strlen($state_id) > 50) {
            return response()->json([
                'success' => false,
                'message' => 'Identificador de estado no válido.'
            ], 422);
        }

        try {
            $chamba = Chamba::where('state_id', $state_id)->first();

            if (!$chamba) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se encontraron datos para este estado'
                ], 404);
            }

            $areas = $chamba->area_chamba ? json_decode($chamba->area_chamba, true) : [];

            $data = [
                'id' => $chamba->id,
                'state_id' => $chamba->state_id,
                'cantidad' => $chamba->cantidad,
                'cantidad_A' => $chamba->cantidad_A,
                'area_chamba' => is_array($areas) ? $areas : [],
                'descripcion' => $chamba->descripcion,
            ];

            return response()->json([
                'success' => true,
                'data' => $data,
            ]);
        } catch (Exception $e) {
            Log::error('Error getByState Chamba:', [
                'state_id' => $state_id,
                'error' => $e->getMessage(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener los datos.'
            ], 500);
        }
    }

    public function delete($state_id)
    {
        if (Gate::denies('eliminar chamba')) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permiso para realizar esta acción.'
            ], 403);
        }

        if (!is_string($state_id) || $state_id === '' || strlen($state_id) > 50) {
            return response()->json([
                'success' => false,
                'message' => 'Identificador de estado no válido.'
            ], 422);
        }

        try {
            $chamba = Chamba::where('state_id', $state_id)->first();

            if (!$chamba) {
                return response()->json([
                    'success' => false,
                    'message' => 'Datos no encontrados',
                ], 404);
            }

            $chamba->delete();

            return response()->json([
                'success' => true,
                'message' => 'Datos eliminados correctamente',
            ]);
        } catch (Exception $e) {
            Log::error('Error al eliminar los datos en ChambaController:', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar los datos'
            ], 500);
        }
    }
}