<?php

namespace App\Http\Controllers;

use App\Models\Curriculum;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Gate;

class CvController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        if (Gate::denies('ver cv')) {
            return redirect()->route('bienvenidos.index')
                ->with('error', 'No tienes permisos para acceder a esta sección.');
        }

        $curriculum = Curriculum::latest()->paginate(10);
        $totalCurriculums = Curriculum::count();

        return view('cv.index', compact('curriculum', 'totalCurriculums'));
    }

    public function create()
    {
        if (Gate::denies('crear cv')) {
            return redirect()->route('bienvenidos.index')
                ->with('error', 'No tienes permisos para acceder a esta sección.');
        }

        return view('cv.create');
    }

    public function store(Request $request)
    {
        if (Gate::denies('crear cv')) {
            return redirect()->route('bienvenidos.index')
                ->with('error', 'No tienes permisos para realizar esta acción.');
        }

        abort(404);
    }

    public function show(string $id)
    {
        if (Gate::denies('show cv') && Gate::denies('ver cv')) {
            return redirect()->route('bienvenidos.index')
                ->with('error', 'No tienes permisos para acceder a esta sección.');
        }

        $curriculum = Curriculum::findOrFail($id);

        return view('cv.show', compact('curriculum'));
    }

    public function edit(string $id)
    {
        if (Gate::denies('editar cv')) {
            return redirect()->route('bienvenidos.index')
                ->with('error', 'No tienes permisos para acceder a esta sección.');
        }

        $curriculum = Curriculum::findOrFail($id);

        return view('cv.edit', compact('curriculum'));
    }

    public function update(Request $request, string $id)
    {
        if (Gate::denies('editar cv')) {
            return redirect()->route('bienvenidos.index')
                ->with('error', 'No tienes permisos para realizar esta acción.');
        }

        abort(404);
    }

    public function destroy(string $id)
    {
       
    
        $curriculum = Curriculum::findOrFail($id);
        $curriculum->delete();
    
        return redirect()->route('cv.index')
            ->with('mensaje', 'Currículum eliminado correctamente.');
    }
}