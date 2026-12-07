<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Certificate;
use Illuminate\Support\Facades\Validator;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Exception;

class CertificateController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        if (Gate::denies('ver certificate')) {
            return redirect()->route('bienvenidos.index')
                ->with('error', 'No tienes permisos para acceder a esta sección.');
        }

        return view('certificate.index');
    }

    public function save(Request $request)
    {
        if (Gate::denies('crear certificate') && Gate::denies('editar certificate')) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permiso para realizar esta acción.'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'state_id' => 'required|string|max:50',
            'cantidad' => 'nullable|string|max:50',
            'area_certificacion' => 'nullable|array',
            'area_certificacion.*' => 'string|max:255',
            'descripcion' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
                'message' => 'Error de validación'
            ], 422);
        }

        $validated = $validator->validated();

        try {
            $areasJson = json_encode($validated['area_certificacion'] ?? [], JSON_UNESCAPED_UNICODE);

            $certificate = Certificate::updateOrCreate(
                ['state_id' => $validated['state_id']],
                [
                    'cantidad' => $validated['cantidad'] ?? null,
                    'area_certificacion' => $areasJson,
                    'descripcion' => $validated['descripcion'] ?? null,
                ]
            );

            return response()->json([
                'success' => true,
                'message' => 'Datos guardados correctamente',
                'data' => $certificate
            ]);
        } catch (Exception $e) {
            Log::error('Error al guardar en CertificateController:', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar los datos.'
            ], 500);
        }
    }

    public function getData()
    {
        if (Gate::denies('ver certificate')) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permiso para realizar esta acción.'
            ], 403);
        }

        try {
            $certificaciones = Certificate::select('id', 'state_id', 'cantidad', 'area_certificacion', 'descripcion')->get();

            $data = $certificaciones->map(function ($item) {
                $areas = $item->area_certificacion ? json_decode($item->area_certificacion, true) : [];
                return [
                    'id' => $item->id,
                    'state_id' => $item->state_id,
                    'cantidad' => $item->cantidad,
                    'area_certificacion' => is_array($areas) ? $areas : [],
                    'descripcion' => $item->descripcion,
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $data,
            ]);
        } catch (Exception $e) {
            Log::error('Error en getData Certificate:', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener datos.'
            ], 500);
        }
    }

    public function getByState($state_id)
    {
        if (Gate::denies('ver certificate')) {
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
            $certificacion = Certificate::where('state_id', $state_id)->first();

            if (!$certificacion) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se encontraron datos para este estado'
                ], 404);
            }

            $areas = $certificacion->area_certificacion ? json_decode($certificacion->area_certificacion, true) : [];

            $data = [
                'id' => $certificacion->id,
                'state_id' => $certificacion->state_id,
                'cantidad' => $certificacion->cantidad,
                'area_certificacion' => is_array($areas) ? $areas : [],
                'descripcion' => $certificacion->descripcion,
            ];

            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (Exception $e) {
            Log::error('Error getByState Certificate:', [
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
        if (Gate::denies('eliminar certificate')) {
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
            $certificacion = Certificate::where('state_id', $state_id)->first();

            if (!$certificacion) {
                return response()->json([
                    'success' => false,
                    'message' => 'Certificación no encontrada'
                ], 404);
            }

            $certificacion->delete();

            return response()->json([
                'success' => true,
                'message' => 'Certificación eliminada correctamente'
            ]);
        } catch (Exception $e) {
            Log::error('Error al eliminar la certificación:', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar la certificación'
            ], 500);
        }
    }
}