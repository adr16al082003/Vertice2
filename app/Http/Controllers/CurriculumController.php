<?php

namespace App\Http\Controllers;

use App\Models\Curriculum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CurriculumController extends Controller
{
    // Mostrar formulario
    public function index()
    {
        return view('curriculum.index');
    }

    // Guardar y generar CV
    public function store(Request $request)
    {
        // 1. Validación
        $data = $request->validate([
            'foto'                => 'nullable|image|max:2048',
            'nombre_completo'     => 'required|string|max:150',
            'edad'                => 'required|integer|min:14|max:99',
            'cedula'              => 'required|string|max:20',
            'ubicacion'           => 'required|string|max:150',
            'telefono'            => 'required|string|max:30',
            'correo'              => 'required|email',
            'redes'               => 'nullable|string|max:255',
            'perfil_profesional'  => 'required|string',
            'experiencia_cargo'   => 'array',
            'experiencia_empresa' => 'array',
            'experiencia_fecha'   => 'array',
            'experiencia_tareas'  => 'array',
            'experiencia_actual'  => 'array',
            'educacion_titulo'    => 'array',
            'educacion_instituto' => 'array',
            'educacion_anio'      => 'array',
            'educacion_estado'    => 'array',
            'cursos_nombre'       => 'array',
            'cursos_institucion'  => 'array',
            'cursos_anio'         => 'array',
            'habilidades'         => 'array',
        ]);

        // 2. Subir foto
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('fotos', 'public');
        }

        // 3. Armar arrays complejos
        $data['experiencia_laboral'] = $this->armarExperiencia($request);
        $data['educacion']           = $this->armarEducacion($request);
        $data['cursos']              = $this->armarCursos($request);
        $data['habilidades']         = array_filter($request->habilidades ?? []);

        // 4. Guardar
        $curriculum = Curriculum::create($data);

        // 5. Redirigir a la vista del CV
        return redirect()->route('curriculum.show', $curriculum->id);
    }

    // Mostrar CV generado
    public function show(Curriculum $curriculum)
    {
        return view('curriculum.show', compact('curriculum'));
    }

    // ----- Helpers privados -----
    private function armarExperiencia(Request $request): array
    {
        $items = [];
        $cargos = $request->experiencia_cargo ?? [];
        $actuales = $request->experiencia_actual ?? [];

        foreach ($cargos as $i => $cargo) {
            if (empty($cargo)) continue;

            // Como usamos un hidden (value=0) + checkbox (value=1) con el mismo name[],
            // cada fila genera 2 entradas: [0, 1] o [0]. Tomamos el último valor del par.
            $baseIndex = $i * 2;
            $valorActual = $actuales[$baseIndex + 1] ?? $actuales[$baseIndex] ?? '0';

            $items[] = [
                'cargo'    => $cargo,
                'empresa'  => $request->experiencia_empresa[$i] ?? '',
                'fecha'    => $request->experiencia_fecha[$i] ?? '',
                'actual'   => $valorActual === '1',
                'tareas'   => array_filter(explode("\n", $request->experiencia_tareas[$i] ?? '')),
            ];
        }
        return $items;
    }

    private function armarEducacion(Request $request): array
    {
        $items = [];
        $titulos = $request->educacion_titulo ?? [];
        $estados = $request->educacion_estado ?? [];

        foreach ($titulos as $i => $titulo) {
            if (empty($titulo)) continue;

            $items[] = [
                'titulo'    => $titulo,
                'instituto' => $request->educacion_instituto[$i] ?? '',
                'anio'      => $request->educacion_anio[$i] ?? '',
                'estado'    => $estados[$i] ?? '',
            ];
        }
        return $items;
    }

    private function armarCursos(Request $request): array
    {
        $items = [];
        $nombres = $request->cursos_nombre ?? [];
        foreach ($nombres as $i => $nombre) {
            if (empty($nombre)) continue;
            $items[] = [
                'nombre'      => $nombre,
                'institucion' => $request->cursos_institucion[$i] ?? '',
                'anio'        => $request->cursos_anio[$i] ?? '',
            ];
        }
        return $items;
    }
}