<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProyectoController extends Controller
{
    public function index()
    {
        return view('proyectos.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titulo_proyecto' => 'required|string|max:255',
            'autor_equipo' => 'required|string|max:255',
            'institucion' => 'nullable|string|max:255',
            'fecha_presentacion' => 'required|date',

            'resumen_ejecutivo' => 'required|string',

            'problema' => 'required|string',
            'justificacion' => 'required|string',

            'objetivo_general' => 'required|string',
            'objetivos_especificos' => 'required|string',

            'analisis_demanda_oferta' => 'required|string',
            'propuesta_valor' => 'required|string',
            'estrategia_comercializacion' => 'required|string',

            'localizacion_tamano' => 'required|string',
            'proceso_productivo' => 'required|string',
            'requerimientos_operativos' => 'required|string',

            'estructura_administrativa' => 'required|string',
            'marco_legal' => 'required|string',

            'inversion_inicial' => 'required|string',
            'costos_operacion' => 'required|string',
            'proyeccion_ingresos' => 'required|string',
            'evaluacion_financiera' => 'required|string',

            'conclusiones_recomendaciones' => 'required|string',

            // Anexos: arreglo de imágenes
            'anexos' => 'nullable|array',
            'anexos.*' => 'image|mimes:jpg,jpeg,png,webp,gif|max:5120',
        ]);

        // Crear primero el proyecto (sin anexos aún)
        $validated['anexos'] = null;
        $proyecto = Proyecto::create($validated);

        // Guardar imágenes de anexos
        $rutasAnexos = [];

        if ($request->hasFile('anexos')) {
            $rutasAnexos = [];
            foreach ($request->file('anexos') as $archivo) {
                $nombre = 'anexo_' . $proyecto->id . '_' . Str::random(10) . '.' . $archivo->getClientOriginalExtension();
                // storeAs('anexos', $nombre, 'public') guarda en storage/app/public/anexos
                $path = $archivo->storeAs('anexos', $nombre, 'public');
                $rutasAnexos[] = $path; // queda: anexos/xxxx.jpg
            }
            $proyecto->anexos = $rutasAnexos;
            $proyecto->save();
        }

        // Generar el HTML directamente en storage/app/proyectos
        
        $html = view('proyectos.documento', ['proyecto' => $proyecto])->render();

        $fileName = 'proyecto_' . $proyecto->id . '_' . now()->format('YmdHis') . '.html';
        $path = 'proyectos/' . $fileName;

        Storage::disk('local')->put($path, $html);

        $proyecto->update(['archivo_path' => $path]);

        return redirect()
            ->route('proyectos.show', $proyecto)
            ->with('success', 'Proyecto generado y guardado en storage correctamente.');
    }

    public function show(Proyecto $proyecto)
    {
        return view('proyectos.show', compact('proyecto'));
    }
}