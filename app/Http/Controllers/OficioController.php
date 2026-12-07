<?php

namespace App\Http\Controllers;

use App\Models\Oficio;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Throwable;

class OficioController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        if (Gate::denies('ver oficio')) {
            return redirect()->route('bienvenidos.index')
                ->with('error', 'No tienes permisos para acceder a esta sección.');
        }

        return view('oficio.index');
    }

    public function save(Request $request)
    {
        if (Gate::denies('crear oficio') && Gate::denies('editar oficio')) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permisos para realizar esta acción.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'state_id'    => 'required|string|max:20|regex:/^[A-Za-z0-9\-_]+$/',
            'cantidad'    => 'nullable|string|max:100',
            'oficio'      => 'nullable|array|max:100',
            'oficio.*'    => 'string|max:200',
            'descripcion' => 'nullable|string|max:2000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
                'message' => 'Error de validación',
            ], 422);
        }

        try {
            $oficioSanitizado = $request->filled('oficio')
                ? array_values(array_filter(array_map('trim', $request->input('oficio', [])), fn($v) => $v !== ''))
                : [];

            $oficio = Oficio::updateOrCreate(
                ['state_id' => trim($request->input('state_id'))],
                [
                    'cantidad'    => $request->input('cantidad'),
                    'oficio'      => json_encode($oficioSanitizado, JSON_UNESCAPED_UNICODE),
                    'descripcion' => $request->input('descripcion'),
                ]
            );

            Log::info('Datos de oficio guardados', [
                'id'       => $oficio->id,
                'state_id' => $oficio->state_id,
                'user_id'  => Auth::id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Datos guardados correctamente',
                'data'    => $oficio,
            ]);
        } catch (Throwable $e) {
            Log::error('Error en OficioController@save', [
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
        if (Gate::denies('ver oficio')) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permisos para acceder a esta información.',
            ], 403);
        }

        try {
            $oficio = Oficio::select('id', 'state_id', 'cantidad', 'oficio', 'descripcion')->get();

            $data = $oficio->map(function ($item) {
                $decodedOficio = is_array($item->oficio)
                    ? $item->oficio
                    : ($item->oficio ? (json_decode($item->oficio, true) ?: []) : []);

                return [
                    'id'          => $item->id,
                    'state_id'    => $item->state_id,
                    'cantidad'    => $item->cantidad,
                    'oficio'      => $decodedOficio,
                    'descripcion' => $item->descripcion,
                ];
            });

            return response()->json([
                'success' => true,
                'data'    => $data,
            ]);
        } catch (Throwable $e) {
            Log::error('Error en OficioController@getData', [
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
        if (Gate::denies('ver oficio')) {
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
            $oficio = Oficio::where('state_id', $state_id)->first();

            if (!$oficio) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se encontraron datos para este estado',
                ], 404);
            }

            $oficioArray = is_array($oficio->oficio)
                ? $oficio->oficio
                : ($oficio->oficio ? (json_decode($oficio->oficio, true) ?: []) : []);

            return response()->json([
                'success' => true,
                'data'    => [
                    'id'          => $oficio->id,
                    'state_id'    => $oficio->state_id,
                    'cantidad'    => $oficio->cantidad,
                    'oficio'      => $oficioArray,
                    'descripcion' => $oficio->descripcion,
                ],
            ]);
        } catch (Throwable $e) {
            Log::error('Error en OficioController@getByState', [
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
        if (Gate::denies('eliminar oficio')) {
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
            $oficio = Oficio::where('state_id', $state_id)->first();

            if (!$oficio) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se encontraron datos para eliminar',
                ], 404);
            }

            $oficio->delete();

            return response()->json([
                'success' => true,
                'message' => 'Datos eliminados correctamente',
            ]);
        } catch (Throwable $e) {
            Log::error('Error en OficioController@delete', [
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