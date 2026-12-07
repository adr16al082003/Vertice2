<?php

namespace App\Http\Controllers;

use App\Models\Tarea;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Throwable;

class TareaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        if (Gate::denies('ver tarea')) {
            return redirect()->route('bienvenidos.index')
                ->with('error', 'No tienes permisos para acceder a esta sección.');
        }

        return view('mapa.index');
    }

    /**
     * Almacena o actualiza el estado de una tarea
     */
    public function guardarEstado(Request $request)
    {
        if (Gate::denies('cambiar estado tarea')) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permisos para realizar esta acción.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'state_id' => 'required|string|max:20|regex:/^[A-Za-z0-9\-_]+$/',
            'status'   => 'required|in:cumplio,no-cumplio,media',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Datos inválidos',
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            $stateId = strtoupper(trim((string) $request->input('state_id')));
            $inputStatus = (string) $request->input('status');
            $dbStatus = $inputStatus === 'no-cumplio' ? 'no_cumplio' : $inputStatus;

            $tarea = Tarea::where('state_id', $stateId)->first();

            if ($tarea) {
                $tarea->update([
                    'status' => $dbStatus,
                ]);
            } else {
                Tarea::create([
                    'state_id' => $stateId,
                    'status'   => $dbStatus,
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Estado guardado correctamente',
                'status'  => $inputStatus,
            ], 200);
        } catch (Throwable $e) {
            Log::error('Error en TareaController@guardarEstado', [
                'user_id' => Auth::id(),
                'error'   => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error al guardar el estado',
            ], 500);
        }
    }

    /**
     * Obtiene el estado de una tarea específica
     */
    public function obtenerEstado($state_id)
    {
        if (Gate::denies('ver tarea')) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permisos para acceder a esta información.',
            ], 403);
        }

        $stateIdLimpio = strtoupper(trim((string) $state_id));
        if (!preg_match('/^[A-Za-z0-9\-_]{1,20}$/', $stateIdLimpio)) {
            return response()->json([
                'success' => false,
                'message' => 'Identificador de estado inválido',
            ], 422);
        }

        try {
            $tarea = Tarea::where('state_id', $stateIdLimpio)->first();

            return response()->json([
                'success' => true,
                'status'  => $tarea ? $tarea->status : null,
                'exists'  => $tarea !== null,
            ], 200);
        } catch (Throwable $e) {
            Log::error('Error en TareaController@obtenerEstado', [
                'state_id' => $stateIdLimpio,
                'user_id'  => Auth::id(),
                'error'    => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error al obtener el estado',
            ], 500);
        }
    }

    /**
     * Obtiene todos los estados guardados
     */
    public function obtenerTodosEstados()
    {
        if (Gate::denies('ver tarea')) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permisos para acceder a esta información.',
            ], 403);
        }

        try {
            $tareas = Tarea::select('state_id', 'status')->get();

            $tareasFormateadas = $tareas->map(function ($tarea) {
                $statusFrontend = $tarea->status === 'no_cumplio' ? 'no-cumplio' : $tarea->status;

                return [
                    'estado_id' => $tarea->state_id,
                    'status'    => $statusFrontend,
                ];
            });

            return response()->json([
                'success' => true,
                'tareas'  => $tareasFormateadas,
            ], 200);
        } catch (Throwable $e) {
            Log::error('Error en TareaController@obtenerTodosEstados', [
                'user_id' => Auth::id(),
                'error'   => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error al obtener los estados',
            ], 500);
        }
    }
}