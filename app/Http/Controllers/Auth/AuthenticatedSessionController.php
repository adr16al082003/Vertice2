<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // 🔒 Rate limiting anti fuerza bruta (5 intentos por minuto por email+IP)
        $this->ensureIsNotRateLimited($request);

        try {
            $request->authenticate();
            $request->session()->regenerate();

            // Limpiar contador al autenticar correctamente
            RateLimiter::clear($this->throttleKey($request));

            return redirect()->intended('/')
                ->with('success', '¡Bienvenido de vuelta!');

        } catch (ValidationException $e) {
            // Registrar intento fallido (cuenta para el rate limit)
            RateLimiter::hit($this->throttleKey($request), 60);

            return redirect()
                ->back()
                ->withErrors($e->errors())
                ->withInput($request->except('password'));

        } catch (\Exception $e) {
            Log::critical('Error crítico en login', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'ip'    => $request->ip(),
            ]);

            return redirect()
                ->back()
                ->with('error', 'Error inesperado. Intente más tarde.')
                ->withInput($request->except('password'));
        }
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        try {
            $user = $request->user();

            Log::info('Logout exitoso', [
                'user_id' => $user?->id,
                'name'    => $user?->name,
                'ip'      => $request->ip(),
            ]);

            Auth::guard('web')->logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect('/login')
                ->with('success', 'Sesión cerrada correctamente.');

        } catch (\Exception $e) {
            Log::error('Error en logout', [
                'error'   => $e->getMessage(),
                'user_id' => $request->user()?->id,
            ]);

            return redirect('/login')
                ->with('error', 'Error al cerrar sesión.');
        }
    }

    /**
     * 🔒 Verifica rate limit antes de intentar autenticar.
     */
    protected function ensureIsNotRateLimited(LoginRequest $request): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey($request), 5)) {
            return;
        }

        $seconds = RateLimiter::availableIn($this->throttleKey($request));

        Log::warning('Intento de login bloqueado por rate limit', [
            'email' => $request->input('email'),
            'ip'    => $request->ip(),
            'retry_after' => $seconds,
        ]);

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Clave única para el rate limiter (email + IP).
     */
    protected function throttleKey(LoginRequest $request): string
    {
        return Str::transliterate(Str::lower($request->input('email')).'|'.$request->ip());
    }
}