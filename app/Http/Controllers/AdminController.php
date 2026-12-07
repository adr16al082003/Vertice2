<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Exception;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    private function validateId($id): int
    {
        if (!is_numeric($id) || (int) $id <= 0 || (string) (int) $id !== (string) $id) {
            abort(404);
        }

        return (int) $id;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (Gate::denies('ver admin')) {
            return redirect()->route('bienvenidos.index')
                ->with('error', 'No tienes permisos para acceder a esta sección.');
        }

        $usuarios = User::orderByDesc('id')->get();
        return view('admin.index', ['usuarios' => $usuarios]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (Gate::denies('crear admin')) {
            return redirect()->route('bienvenidos.index')
                ->with('error', 'No tienes permisos para acceder a esta sección.');
        }

        $roles = Role::all();
        return view('admin.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (Gate::denies('crear admin')) {
            return redirect()->route('bienvenidos.index')
                ->with('error', 'No tienes permisos para realizar esta acción.');
        }

        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email:rfc,dns|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'rol'      => 'required|string|exists:roles,name',
        ]);

        try {
            $usuario = new User();
            $usuario->name          = $validated['name'];
            $usuario->email         = $validated['email'];
            $usuario->password      = Hash::make($validated['password']);
            $usuario->fecha_ingreso = now()->toDateString();

            $usuario->save();
            $usuario->assignRole($validated['rol']);

            return redirect()->route('admin.index')
                ->with('mensaje', 'Se ha registrado exitosamente');
        } catch (Exception $e) {
            Log::error('Error al crear usuario en AdminController:', ['error' => $e->getMessage()]);
            return back()
                ->with('error', 'No se pudo registrar el usuario. Intente nuevamente.')
                ->withInput();
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        if (Gate::denies('editar admin')) {
            return redirect()->route('bienvenidos.index')
                ->with('error', 'No tienes permisos para acceder a esta sección.');
        }

        $validId = $this->validateId($id);
        $usuario = User::findOrFail($validId);
        $roles = Role::all();
        $rolUsuario = $usuario->roles->first()?->name;

        return view('admin.edit', compact('usuario', 'roles', 'rolUsuario'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        if (Gate::denies('editar admin')) {
            return redirect()->route('bienvenidos.index')
                ->with('error', 'No tienes permisos para realizar esta acción.');
        }

        $validId = $this->validateId($id);
        $usuario = User::findOrFail($validId);

        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email:rfc,dns|max:255|unique:users,email,' . $validId,
            'password' => 'nullable|string|min:8|confirmed',
            'rol'      => 'required|string|exists:roles,name',
        ]);

        try {
            $usuario->name  = $validated['name'];
            $usuario->email = $validated['email'];

            if (!empty($validated['password'])) {
                $usuario->password = Hash::make($validated['password']);
            }

            $usuario->save();
            $usuario->syncRoles([$validated['rol']]);

            return redirect()
                ->route('admin.index')
                ->with('mensaje', 'Usuario actualizado correctamente');
        } catch (Exception $e) {
            Log::error('Error al actualizar usuario en AdminController:', ['id' => $validId, 'error' => $e->getMessage()]);
            return back()
                ->with('error', 'No se pudo actualizar el usuario')
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        if (Gate::denies('eliminar admin')) {
            return redirect()->route('bienvenidos.index')
                ->with('error', 'No tienes permisos para realizar esta acción.');
        }

        $validId = $this->validateId($id);

        if ((int) Auth::id() === $validId) {
            return back()->with('error', 'No puedes eliminar tu propio usuario.');
        }

        try {
            $usuario = User::findOrFail($validId);
            $usuario->delete();

            return redirect()
                ->route('admin.index')
                ->with('mensaje', 'Se ha eliminado exitosamente');
        } catch (Exception $e) {
            Log::error('Error al eliminar usuario en AdminController:', ['id' => $validId, 'error' => $e->getMessage()]);
            return back()->with('error', 'No se pudo eliminar el usuario. Intente nuevamente.');
        }
    }
}