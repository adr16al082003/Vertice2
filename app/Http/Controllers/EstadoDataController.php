<?php

namespace App\Http\Controllers;

use App\Models\EstadoMapa;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Throwable;

class EstadoMapaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function guardar(Request $request)
    {
        if (Gate::denies('cambiar estado tarea') && Gate::denies('ver tarea')) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permisos para realizar esta acción.',
            ], 403);
        }

        $nombres = $this->getNombresEstados();

        $validated = $request->validate([
            'codigo_estado' => ['required', 'string', 'max:10', 'in:' . implode(',', array_keys($nombres))],
            'status'        => 'required|in:cumplio,no_cumplio,media',
        ]);

        try {
            $codigo = strtoupper(trim($validated['codigo_estado']));
            $nombre = $nombres[$codigo] ?? 'Desconocido';

            $estado = EstadoMapa::updateOrCreate(
                ['codigo_estado' => $codigo],
                [
                    'estado_nombre' => $nombre,
                    'status'        => $validated['status'],
                ]
            );

            return response()->json([
                'success' => true,
                'message' => 'Estado guardado correctamente',
                'data'    => $estado,
            ]);
        } catch (Throwable $e) {
            Log::error('Error al guardar estado de mapa', [
                'user_id' => Auth::id(),
                'error'   => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error al guardar el estado',
            ], 500);
        }
    }

    public function obtener()
    {
        if (Gate::denies('ver tarea')) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permisos para acceder a esta información.',
            ], 403);
        }

        try {
            $estados = EstadoMapa::all()->keyBy('codigo_estado');

            return response()->json([
                'success' => true,
                'data'    => $estados,
            ]);
        } catch (Throwable $e) {
            Log::error('Error al obtener estados de mapa', [
                'user_id' => Auth::id(),
                'error'   => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error al obtener estados',
            ], 500);
        }
    }

    public function mostrar($codigo)
    {
        if (Gate::denies('ver tarea')) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permisos para acceder a esta información.',
            ], 403);
        }

        $codigoLimpio = strtoupper(trim((string) $codigo));
        if (!preg_match('/^VE-[A-Z]$/', $codigoLimpio)) {
            return response()->json([
                'success' => false,
                'message' => 'Código de estado inválido',
            ], 422);
        }

        try {
            $estado = EstadoMapa::where('codigo_estado', $codigoLimpio)->first();

            if (!$estado) {
                return response()->json([
                    'success' => false,
                    'message' => 'Estado no encontrado',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data'    => $estado,
            ]);
        } catch (Throwable $e) {
            Log::error('Error al mostrar estado de mapa', [
                'codigo'  => $codigoLimpio,
                'user_id' => Auth::id(),
                'error'   => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error al obtener estado',
            ], 500);
        }
    }

    private function getNombresEstados(): array
    {
        return [
            'VE-A' => 'Distrito Capital',
            'VE-B' => 'Anzoátegui',
            'VE-C' => 'Apure',
            'VE-D' => 'Aragua',
            'VE-E' => 'Barinas',
            'VE-F' => 'Bolívar',
            'VE-G' => 'Carabobo',
            'VE-H' => 'Cojedes',
            'VE-I' => 'Falcón',
            'VE-J' => 'Guárico',
            'VE-K' => 'Lara',
            'VE-L' => 'Mérida',
            'VE-M' => 'Miranda',
            'VE-N' => 'Monagas',
            'VE-O' => 'Nueva Esparta',
            'VE-P' => 'Portuguesa',
            'VE-R' => 'Sucre',
            'VE-S' => 'Táchira',
            'VE-T' => 'Trujillo',
            'VE-U' => 'Yaracuy',
            'VE-V' => 'Zulia',
            'VE-W' => 'Dependencias Federales',
            'VE-X' => 'Vargas',
            'VE-Y' => 'Delta Amacuro',
            'VE-Z' => 'Amazonas',
        ];
    }
}