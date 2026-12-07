<?php

namespace App\Http\Controllers;

use App\Models\EstructuraCosto;
use Illuminate\Http\Request;

class EstructuraCostoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('estructura-costos.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre_producto' => 'required|string|max:255',
            'nombre_emprendimiento' => 'nullable|string|max:255',
            'tipo_emprendimiento' => 'required|in:productor,vendedor,servicios',
            'descripcion_producto' => 'nullable|string|max:1000',

            'cantidad_vender' => 'required|integer|min:1',
            'periodo_venta' => 'required|in:dia,semana,mes',

            'gasto_materia_prima' => 'required|numeric|min:0',
            'gasto_empaque_presentacion' => 'required|numeric|min:0',
            'gasto_delivery_transporte' => 'required|numeric|min:0',
            'costo_producto_unidad' => 'required|numeric|min:0',
            'otros_costos_variables' => 'required|numeric|min:0',

            'gasto_personal' => 'required|numeric|min:0',
            'gasto_alquiler_espacio' => 'required|numeric|min:0',
            'gasto_servicios_basicos' => 'required|numeric|min:0',
            'gasto_herramientas_digitales' => 'required|numeric|min:0',
            'gasto_equipamiento_mantenimiento' => 'required|numeric|min:0',

            'publicidad_marketing' => 'required|numeric|min:0',
            'gastos_administrativos_legales' => 'required|numeric|min:0',

            'porcentaje_mermas' => 'required|numeric|min:0|max:100',
            'fondo_imprevistos' => 'required|numeric|min:0',

            'margen_ganancia_deseado' => 'required|numeric|min:0|max:99',
        ]);

        $multiplicador = match ($validated['periodo_venta']) {
            'dia' => 30,
            'semana' => 4,
            'mes' => 1,
        };
        $unidadesMes = $validated['cantidad_vender'] * $multiplicador;

        $gastosVariablesTotales =
            $validated['gasto_materia_prima']
            + $validated['gasto_empaque_presentacion']
            + $validated['gasto_delivery_transporte']
            + $validated['otros_costos_variables'];

        $cvuBase = ($gastosVariablesTotales / $validated['cantidad_vender'])
                 + $validated['costo_producto_unidad'];

        $cvuConMerma = $cvuBase * (1 + ($validated['porcentaje_mermas'] / 100));

        $cfm =
            $validated['gasto_personal']
            + $validated['gasto_alquiler_espacio']
            + $validated['gasto_servicios_basicos']
            + $validated['gasto_herramientas_digitales']
            + $validated['gasto_equipamiento_mantenimiento']
            + $validated['publicidad_marketing']
            + $validated['gastos_administrativos_legales']
            + $validated['fondo_imprevistos'];

        $cfu = $unidadesMes > 0 ? $cfm / $unidadesMes : 0;
        $ctu = $cvuConMerma + $cfu;

        $margen = $validated['margen_ganancia_deseado'] / 100;
        $precioVenta = $margen < 1 ? $ctu / (1 - $margen) : $ctu;

        $gananciaUnitaria = $precioVenta - $ctu;
        $gananciaMensual = $gananciaUnitaria * $unidadesMes;
        $margenBrutoPct = $precioVenta > 0 ? (($precioVenta - $cvuConMerma) / $precioVenta) * 100 : 0;
        $puntoEquilibrio = $gananciaUnitaria > 0 ? $cfm / $gananciaUnitaria : 0;

        $estructura = EstructuraCosto::create(array_merge($validated, [
            'unidades_estimadas_mes' => $unidadesMes,
            'costo_variable_unitario' => round($cvuConMerma, 2),
            'costo_fijo_mensual' => round($cfm, 2),
            'costo_fijo_unitario' => round($cfu, 2),
            'costo_total_unitario' => round($ctu, 2),
            'precio_venta' => round($precioVenta, 2),
            'ganancia_unitaria' => round($gananciaUnitaria, 2),
            'ganancia_mensual' => round($gananciaMensual, 2),
            'punto_equilibrio_unidades' => round($puntoEquilibrio, 2),
            'margen_bruto_pct' => round($margenBrutoPct, 2),
        ]));

        return redirect()
            ->route('estructura-costos.show', $estructura->id)
            ->with('success', 'Estructura de costos calculada correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(EstructuraCosto $estructuraCosto)
    {
        return view('estructura-costos.show', compact('estructuraCosto'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(EstructuraCosto $estructuraCosto)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, EstructuraCosto $estructuraCosto)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EstructuraCosto $estructuraCosto)
    {
        //
    }
}