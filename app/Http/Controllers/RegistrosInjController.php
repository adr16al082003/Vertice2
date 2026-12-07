<?php
// app/Http/Controllers/RegistrosInjController.php

namespace App\Http\Controllers;

use App\Models\RegistrosInj;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class RegistrosInjController extends Controller
{
    public function index()
    {
        $registros = RegistrosInj::orderBy('created_at', 'desc')->paginate(10);
        return view('registrosInj.index', compact('registros'));
    }

    public function create()
    {
        return view('registrosInj.create');
    }

    public function success($id)
    {
        $registro = RegistrosInj::findOrFail($id);
        return view('registrosInj.success', compact('registro'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            'nacionalidad' => 'required|string|max:100',
            'cedula' => 'required|string|max:20|unique:registros_injs',
            'telefono' => 'nullable|string|max:20',
            'correo' => 'required|email|max:255',
            'fecha' => 'required|date',
            'edad' => 'required|string|max:10',
            'estado' => 'required|string|max:100',
            'municipio' => 'required|string|max:100',
            'parroquia' => 'required|string|max:100',
            'comuna' => 'required|string|max:100',
            'tipo' => 'required|string',
            'descripcion' => 'required|string',
            'img1' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'img2' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'documentacion' => 'nullable|file|mimes:pdf,doc,docx|max:5120'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Manejo de imágenes
            $img1Path = $request->file('img1')->store('registros/imagenes', 'public');
            $img2Path = $request->file('img2')->store('registros/imagenes', 'public');
            
            $documentacionPath = null;
            if ($request->hasFile('documentacion')) {
                $documentacionPath = $request->file('documentacion')->store('registros/documentos', 'public');
            }

            $registro = RegistrosInj::create([
                'nombre' => $request->nombre,
                'nacionalidad' => $request->nacionalidad,
                'cedula' => $request->cedula,
                'telefono' => $request->telefono,
                'correo' => $request->correo,
                'fecha' => $request->fecha,
                'edad' => $request->edad,
                'estado' => $request->estado,
                'municipio' => $request->municipio,
                'parroquia' => $request->parroquia,
                'comuna' => $request->comuna,
                'tipo' => $request->tipo,
                'descripcion' => $request->descripcion,
                'img1' => $img1Path,
                'img2' => $img2Path,
                'documentacion' => $documentacionPath,
                'estatus' => 'pendiente'
            ]);

            
            return redirect()->route('registrosInj.success', $registro->id)
        ->with('success', 'Registro creado exitosamente');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al crear el registro: ' . $e->getMessage())
                ->withInput();
        }
    }
}