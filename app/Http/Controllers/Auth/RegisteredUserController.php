<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        try {
            // Validar datos con mensajes personalizados
            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255', 'regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/'],
                'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
                'password' => ['required', 'confirmed', Rules\Password::defaults()],
            ], [
                'name.required' => 'El nombre completo es obligatorio.',
                'name.regex' => 'El nombre solo debe contener letras y espacios.',
                'name.max' => 'El nombre no puede exceder los 255 caracteres.',
                'email.required' => 'El correo electrónico es obligatorio.',
                'email.email' => 'Ingrese un correo electrónico válido.',
                'email.unique' => 'Este correo electrónico ya está registrado.',
                'password.required' => 'La contraseña es obligatoria.',
                'password.confirmed' => 'Las contraseñas no coinciden.',
            ]);

            // Crear usuario con try-catch específico para la BD
            try {
                $user = User::create([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'password' => Hash::make($validated['password']),
                    'fecha_ingreso' => now()->format('Y-m-d'),
                ]);
            } catch (\Exception $e) {
                Log::error('Error al crear usuario en BD', [
                    'error' => $e->getMessage(),
                    'email' => $validated['email'],
                    'trace' => $e->getTraceAsString()
                ]);
                
                return redirect()
                    ->back()
                    ->with('error', 'Error al crear la cuenta. Intente nuevamente.')
                    ->withInput($request->except('password', 'password_confirmation'));
            }

            // Disparar evento de registro
            try {
                event(new Registered($user));
            } catch (\Exception $e) {
                Log::warning('Error al disparar evento Registered', [
                    'error' => $e->getMessage(),
                    'user_id' => $user->id,
                    'email' => $user->email
                ]);
                // Continuamos aunque falle el evento
            }

            // Iniciar sesión automáticamente
            try {
                Auth::login($user);
            } catch (\Exception $e) {
                Log::error('Error al iniciar sesión después de registro', [
                    'error' => $e->getMessage(),
                    'user_id' => $user->id,
                    'email' => $user->email
                ]);
                
                return redirect()
                    ->route('login')
                    ->with('success', 'Registro exitoso. Por favor inicia sesión.');
            }

            // Registrar éxito en logs
            Log::info('Nuevo usuario registrado', [
                'user_id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]);

            // Redireccionar con mensaje de éxito
            return redirect()
                ->intended('/')
                ->with('success', '¡Bienvenido! Tu cuenta ha sido creada exitosamente.');

        } catch (ValidationException $e) {
            // Re-lanzar excepciones de validación
            throw $e;
        } catch (\Exception $e) {
            // Registrar error crítico
            Log::critical('Error crítico en registro de usuario', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'email' => $request->email,
                'ip' => $request->ip()
            ]);

            // Redireccionar con mensaje genérico de error
            return redirect()
                ->back()
                ->with('error', 'Ocurrió un error inesperado. Por favor, intente más tarde.')
                ->withInput($request->except('password', 'password_confirmation'));
        }
    }
}