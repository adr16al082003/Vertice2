<?php

namespace App\Http\Controllers;

use App\Models\Emprender;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Throwable;

class EmprenderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        if (Gate::denies('ver emprender')) {
            return redirect()->route('bienvenidos.index')
                ->with('error', 'No tienes permisos para acceder a esta sección.');
        }

        return view('emprender.index');
    }

    public function save(Request $request)
    {
        if (Gate::denies('crear emprender') && Gate::denies('editar emprender')) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permisos para realizar esta acción.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'state_id'          => 'required|string|max:20|regex:/^[A-Za-z0-9\-_]+$/',
            'cantidad'          => 'nullable|string|max:100',
            'emprendimiento'    => 'nullable|array|max:100',
            'emprendimiento.*'  => 'string|max:200',
            'descripcion'       => 'nullable|string|max:2000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
                'message' => 'Error de validación',
            ], 422);
        }

        try {
            $emprendimientoSanitizado = $request->filled('emprendimiento')
                ? array_values(array_filter(array_map('trim', $request->input('emprendimiento', [])), fn($v) => $v !== ''))
                : [];

            $emprender = Emprender::updateOrCreate(
                ['state_id' => trim($request->input('state_id'))],
                [
                    'cantidad'       => $request->input('cantidad'),
                    'emprendimiento' => json_encode($emprendimientoSanitizado, JSON_UNESCAPED_UNICODE),
                    'descripcion'    => $request->input('descripcion'),
                ]
            );

            Log::info('Datos de emprender guardados', [
                'id' => $emprender->id,
                'state_id' => $emprender->state_id,
                'user_id' => Auth::id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Datos guardados correctamente',
                'data'    => $emprender,
            ]);
        } catch (Throwable $e) {
            Log::error('Error en EmprenderController@save', [
                'user_id' => Auth::id(),
                'error'   => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error al guardar datos',
            ], 500);
        }
    }

    public function getData()
    {
        if (Gate::denies('ver emprender')) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permisos para acceder a esta información.',
            ], 403);
        }

        try {
            $emprender = Emprender::select('id', 'state_id', 'cantidad', 'emprendimiento', 'descripcion')->get();

            $data = $emprender->map(function ($item) {
                $decoded = is_array($item->emprendimiento)
                    ? $item->emprendimiento
                    : ($item->emprendimiento ? (json_decode($item->emprendimiento, true) ?: []) : []);

                return [
                    'id'             => $item->id,
                    'state_id'       => $item->state_id,
                    'cantidad'       => $item->cantidad,
                    'emprendimiento' => $decoded,
                    'descripcion'    => $item->descripcion,
                ];
            });

            return response()->json([
                'success' => true,
                'data'    => $data,
            ]);
        } catch (Throwable $e) {
            Log::error('Error en EmprenderController@getData', [
                'user_id' => Auth::id(),
                'error'   => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error al obtener datos',
            ], 500);
        }
    }

    public function getByState($state_id)
    {
        if (Gate::denies('ver emprender')) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permisos para acceder a esta información.',
            ], 403);
        }

        if (!is_string($state_id) || !preg_match('/^[A-Za-z0-9\-_]{1,20}$/', $state_id)) {
            return response()->json([
                'success' => false,
                'message' => 'Identificador de estado inválido',
            ], 422);
        }

        try {
            $emprender = Emprender::where('state_id', $state_id)->first();

            if (!$emprender) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se encontraron datos para este estado',
                ], 404);
            }

            $emprenderArray = is_array($emprender->emprendimiento)
                ? $emprender->emprendimiento
                : ($emprender->emprendimiento ? (json_decode($emprender->emprendimiento, true) ?: []) : []);

            return response()->json([
                'success' => true,
                'data'    => [
                    'id'             => $emprender->id,
                    'state_id'       => $emprender->state_id,
                    'cantidad'       => $emprender->cantidad,
                    'emprendimiento' => $emprenderArray,
                    'descripcion'    => $emprender->descripcion,
                ],
            ]);
        } catch (Throwable $e) {
            Log::error('Error en EmprenderController@getByState', [
                'state_id' => $state_id,
                'user_id'  => Auth::id(),
                'error'    => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error al obtener los datos',
            ], 500);
        }
    }

    public function delete($state_id)
    {
        if (Gate::denies('eliminar emprender')) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permisos para eliminar datos.',
            ], 403);
        }

        if (!is_string($state_id) || !preg_match('/^[A-Za-z0-9\-_]{1,20}$/', $state_id)) {
            return response()->json([
                'success' => false,
                'message' => 'Identificador de estado inválido',
            ], 422);
        }

        try {
            $emprender = Emprender::where('state_id', $state_id)->first();

            if (!$emprender) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se encontraron datos para eliminar',
                ], 404);
            }

            $emprender->delete();

            return response()->json([
                'success' => true,
                'message' => 'Datos eliminados correctamente',
            ]);
        } catch (Throwable $e) {
            Log::error('Error en EmprenderController@delete', [
                'state_id' => $state_id,
                'user_id'  => Auth::id(),
                'error'    => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar datos',
            ], 500);
        }
    }
}