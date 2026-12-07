<?php

namespace App\Http\Controllers;

use App\Models\RegistrosInj;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\File;
use Throwable;

class GerenciaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        if (Gate::denies('ver adminGe')) {
            return redirect()->route('bienvenidos.index')
                ->with('error', 'No tienes permisos para acceder a esta sección.');
        }

        $registros = RegistrosInj::orderByDesc('id')->get();

        return view('adminGe.index', compact('registros'));
    }

    public function show($id)
    {
        if (Gate::denies('show adminGe') && Gate::denies('ver adminGe')) {
            return redirect()->route('bienvenidos.index')
                ->with('error', 'No tienes permisos para acceder a esta sección.');
        }

        $registro = RegistrosInj::findOrFail($id);
        $datos = $registro->toArray();

        return view('adminGe.show', compact('registro', 'datos'));
    }

    public function edit($id)
    {
        if (Gate::denies('editar adminGe')) {
            return redirect()->route('bienvenidos.index')
                ->with('error', 'No tienes permisos para acceder a esta sección.');
        }

        $registro = RegistrosInj::findOrFail($id);
        $datos = $registro->toArray();

        return view('adminGe.edit', compact('registro', 'datos'));
    }

    public function update(Request $request, $id)
    {
        if (Gate::denies('editar adminGe')) {
            return redirect()->route('bienvenidos.index')
                ->with('error', 'No tienes permisos para acceder a esta sección.');
        }

        $registro = RegistrosInj::findOrFail($id);

        $validated = $request->validate([
            'nombre'               => 'required|string|max:255',
            'nacionalidad'         => 'required|in:V,E',
            'cedula'               => 'required|string|max:20',
            'telefono'             => 'nullable|string|max:20',
            'correo'               => 'required|email|max:255',
            'fecha'                => 'required|date',
            'edad'                 => 'required|integer|min:1|max:120',
            'estado'               => 'required|string|max:100',
            'municipio'            => 'required|string|max:100',
            'parroquia'            => 'required|string|max:100',
            'comuna'               => 'required|string|max:255',
            'tipo'                 => 'nullable|string|max:100',
            'descripcion'          => 'nullable|string|max:5000',
            'estatus'              => 'nullable|string|max:50|in:pendiente,aprobado,rechazado,procesando',
            'eliminar_documentacion' => 'nullable|boolean',
            'eliminar_img1'        => 'nullable|boolean',
            'eliminar_img2'        => 'nullable|boolean',
            'img1'                 => ['nullable', File::image()->types(['jpg', 'jpeg', 'png', 'webp'])->max(2048)],
            'img2'                 => ['nullable', File::image()->types(['jpg', 'jpeg', 'png', 'webp'])->max(2048)],
            'documentacion'        => ['nullable', File::types(['pdf', 'doc', 'docx'])->max(5120)],
        ]);

        $archivosNuevos = [];
        $archivosAntiguosParaBorrar = [];

        try {
            $registro->nombre       = trim($validated['nombre']);
            $registro->nacionalidad = $validated['nacionalidad'];
            $registro->cedula       = trim($validated['cedula']);
            $registro->telefono     = $validated['telefono'] !== null ? trim($validated['telefono']) : null;
            $registro->correo       = trim($validated['correo']);
            $registro->fecha        = $validated['fecha'];
            $registro->edad         = (string) $validated['edad'];
            $registro->estado       = trim($validated['estado']);
            $registro->municipio    = trim($validated['municipio']);
            $registro->parroquia    = trim($validated['parroquia']);
            $registro->comuna       = trim($validated['comuna']);

            if ($request->has('tipo')) {
                $registro->tipo = $validated['tipo'] !== null ? trim($validated['tipo']) : null;
            }

            if ($request->has('descripcion')) {
                $registro->descripcion = $validated['descripcion'];
            }

            // Documentación
            if ($request->hasFile('documentacion')) {
                $archivo = $request->file('documentacion');
                $ext = strtolower($archivo->extension() ?: 'pdf');
                $nombreArchivo = Str::uuid()->toString() . '.' . $ext;
                $nuevaRuta = $archivo->storeAs('documentos', $nombreArchivo, 'public');
                $archivosNuevos[] = $nuevaRuta;

                if ($registro->documentacion) {
                    $archivosAntiguosParaBorrar[] = $registro->documentacion;
                }
                $registro->documentacion = $nuevaRuta;
            } elseif ($request->boolean('eliminar_documentacion')) {
                if ($registro->documentacion) {
                    $archivosAntiguosParaBorrar[] = $registro->documentacion;
                }
                $registro->documentacion = null;
            }

            // Imagen 1
            if ($request->hasFile('img1')) {
                $archivo = $request->file('img1');
                $ext = strtolower($archivo->extension() ?: 'jpg');
                $nombreArchivo = Str::uuid()->toString() . '.' . $ext;
                $nuevaRuta = $archivo->storeAs('registros', $nombreArchivo, 'public');
                $archivosNuevos[] = $nuevaRuta;

                if ($registro->img1) {
                    $archivosAntiguosParaBorrar[] = $registro->img1;
                }
                $registro->img1 = $nuevaRuta;
            } elseif ($request->boolean('eliminar_img1')) {
                if ($registro->img1) {
                    $archivosAntiguosParaBorrar[] = $registro->img1;
                }
                $registro->img1 = null;
            }

            // Imagen 2
            if ($request->hasFile('img2')) {
                $archivo = $request->file('img2');
                $ext = strtolower($archivo->extension() ?: 'jpg');
                $nombreArchivo = Str::uuid()->toString() . '.' . $ext;
                $nuevaRuta = $archivo->storeAs('registros', $nombreArchivo, 'public');
                $archivosNuevos[] = $nuevaRuta;

                if ($registro->img2) {
                    $archivosAntiguosParaBorrar[] = $registro->img2;
                }
                $registro->img2 = $nuevaRuta;
            } elseif ($request->boolean('eliminar_img2')) {
                if ($registro->img2) {
                    $archivosAntiguosParaBorrar[] = $registro->img2;
                }
                $registro->img2 = null;
            }

            if ($request->has('estatus') && $validated['estatus'] !== null) {
                if (Gate::allows('editar adminGe') || $validated['estatus'] === $registro->estatus) {
                    $registro->estatus = $validated['estatus'];
                } else {
                    return redirect()->back()
                        ->with('error', 'No tienes permisos para cambiar el estatus de este registro.')
                        ->withInput();
                }
            }

            $registro->save();

            foreach ($archivosAntiguosParaBorrar as $rutaVieja) {
                if (Storage::disk('public')->exists($rutaVieja)) {
                    Storage::disk('public')->delete($rutaVieja);
                }
            }

            return redirect()->route('adminGe.index')
                ->with('mensaje', 'Registro actualizado correctamente');
        } catch (Throwable $e) {
            foreach ($archivosNuevos as $rutaNueva) {
                if (Storage::disk('public')->exists($rutaNueva)) {
                    Storage::disk('public')->delete($rutaNueva);
                }
            }

            Log::error('Error en GerenciaController@update', [
                'id'      => $registro->id,
                'user_id' => Auth::id(),
                'error'   => $e->getMessage(),
            ]);

            return redirect()->back()
                ->with('error', 'Error al actualizar el registro')
                ->withInput();
        }
    }

    public function destroy($id)
    {
        if (Gate::denies('eliminar adminGe')) {
            return redirect()->route('bienvenidos.index')
                ->with('error', 'No tienes permisos para acceder a esta sección.');
        }

        try {
            $registro = RegistrosInj::findOrFail($id);
            $archivos = array_filter([
                $registro->documentacion,
                $registro->img1,
                $registro->img2,
            ]);

            $registro->delete();

            foreach ($archivos as $ruta) {
                if (Storage::disk('public')->exists($ruta)) {
                    Storage::disk('public')->delete($ruta);
                }
            }

            return redirect()->route('adminGe.index')
                ->with('mensaje', 'Registro eliminado correctamente');
        } catch (Throwable $e) {
            Log::error('Error en GerenciaController@destroy', [
                'id'      => $id,
                'user_id' => Auth::id(),
                'error'   => $e->getMessage(),
            ]);

            return redirect()->route('adminGe.index')
                ->with('error', 'Error al eliminar el registro');
        }
    }
}