<?php

namespace App\Http\Controllers;

use App\Models\Produccion;
use App\Models\TipoProduccion;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Throwable;

class ProduccionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        if (Gate::denies('ver produccion')) {
            return redirect()->route('bienvenidos.index')
                ->with('error', 'No tienes permisos para acceder a esta sección.');
        }

        $ocupaciones = TipoProduccion::all();

        return view('produccion.index', compact('ocupaciones'));
    }

    public function save(Request $request)
    {
        if (Gate::denies('crear produccion') && Gate::denies('editar produccion')) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permisos para realizar esta acción.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'state_id'     => 'required|string|max:20|regex:/^[A-Za-z0-9\-_]+$/',
            'produccion'   => 'required|array|max:100',
            'produccion.*' => 'string|max:200',
            'descripcion'  => 'nullable|string|max:500',
            'tarea'        => 'nullable|string|max:2000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
                'message' => 'Error de validación',
            ], 422);
        }

        try {
            $produccionSanitizada = array_values(array_filter(
                array_map('trim', $request->input('produccion', [])),
                fn($v) => $v !== ''
            ));

            $produccion = Produccion::updateOrCreate(
                ['state_id' => trim($request->input('state_id'))],
                [
                    'produccion'  => json_encode($produccionSanitizada, JSON_UNESCAPED_UNICODE),
                    'descripcion' => $request->input('descripcion'),
                    'tarea'       => $request->input('tarea'),
                ]
            );

            Log::info('Datos de producción guardados', [
                'id'       => $produccion->id,
                'state_id' => $produccion->state_id,
                'user_id'  => Auth::id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Datos guardados correctamente',
                'data'    => $produccion,
            ]);
        } catch (Throwable $e) {
            Log::error('Error en ProduccionController@save', [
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
        if (Gate::denies('ver produccion')) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permisos para acceder a esta información.',
            ], 403);
        }

        try {
            $producciones = Produccion::select('id', 'state_id', 'produccion', 'descripcion', 'tarea')->get();

            $data = $producciones->map(function ($item) {
                $decodedProduccion = is_array($item->produccion)
                    ? $item->produccion
                    : ($item->produccion ? (json_decode($item->produccion, true) ?: []) : []);

                return [
                    'id'          => $item->id,
                    'state_id'    => $item->state_id,
                    'produccion'  => $decodedProduccion,
                    'descripcion' => $item->descripcion,
                    'tarea'       => $item->tarea,
                ];
            });

            return response()->json([
                'success' => true,
                'data'    => $data,
            ]);
        } catch (Throwable $e) {
            Log::error('Error en ProduccionController@getData', [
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
        if (Gate::denies('ver produccion')) {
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
            $produccion = Produccion::where('state_id', $state_id)->first();

            if (!$produccion) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se encontraron datos para este estado',
                ], 404);
            }

            $produccionArray = is_array($produccion->produccion)
                ? $produccion->produccion
                : ($produccion->produccion ? (json_decode($produccion->produccion, true) ?: []) : []);

            return response()->json([
                'success' => true,
                'data'    => [
                    'id'          => $produccion->id,
                    'state_id'    => $produccion->state_id,
                    'produccion'  => $produccionArray,
                    'descripcion' => $produccion->descripcion,
                    'tarea'       => $produccion->tarea,
                ],
            ]);
        } catch (Throwable $e) {
            Log::error('Error en ProduccionController@getByState', [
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
        if (Gate::denies('eliminar produccion')) {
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
            $produccion = Produccion::where('state_id', $state_id)->first();

            if (!$produccion) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se encontraron datos para eliminar',
                ], 404);
            }

            $produccion->delete();

            return response()->json([
                'success' => true,
                'message' => 'Datos eliminados correctamente',
            ]);
        } catch (Throwable $e) {
            Log::error('Error en ProduccionController@delete', [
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