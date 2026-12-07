<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:6'],
        ];
    }

    /**
     * Get custom error messages
     */
    public function messages(): array
    {
        return [
            'name.required' => 'El nombre de usuario es obligatorio.',
            'name.max' => 'El nombre de usuario no puede exceder los 255 caracteres.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos 6 caracteres.',
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function authenticate(): void
    {
        try {
            // Verificar rate limiting
            $this->ensureIsNotRateLimited();

            // Intentar autenticación
            if (!Auth::attempt($this->only('name', 'password'), $this->boolean('remember'))) {
                // Registrar intento fallido
                Log::warning('Intento de login fallido', [
                    'name' => $this->input('name'),
                    'ip' => $this->ip(),
                    'user_agent' => $this->userAgent()
                ]);

                RateLimiter::hit($this->throttleKey());

                throw ValidationException::withMessages([
                    'name' => trans('auth.failed'),
                ]);
            }

            // Autenticación exitosa
            $user = Auth::user();
            
            Log::info('Login exitoso', [
                'user_id' => $user->id,
                'name' => $user->name,
                'ip' => $this->ip(),
                'user_agent' => $this->userAgent()
            ]);

            RateLimiter::clear($this->throttleKey());

        } catch (ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            Log::error('Error en autenticación', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'name' => $this->input('name'),
                'ip' => $this->ip()
            ]);

            throw ValidationException::withMessages([
                'name' => 'Error al iniciar sesión. Intente nuevamente.',
            ]);
        }
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        try {
            $maxAttempts = 5;

            if (!RateLimiter::tooManyAttempts($this->throttleKey(), $maxAttempts)) {
                return;
            }

            event(new Lockout($this));

            $seconds = RateLimiter::availableIn($this->throttleKey());

            Log::warning('Rate limit excedido', [
                'name' => $this->input('name'),
                'ip' => $this->ip(),
                'wait_seconds' => $seconds
            ]);

            throw ValidationException::withMessages([
                'name' => trans('auth.throttle', [
                    'seconds' => $seconds,
                    'minutes' => ceil($seconds / 60),
                ]),
            ]);

        } catch (ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            Log::error('Error en rate limiting', [
                'error' => $e->getMessage(),
                'name' => $this->input('name')
            ]);

            throw ValidationException::withMessages([
                'name' => 'Demasiados intentos. Espere unos minutos.',
            ]);
        }
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('name')) . '|' . $this->ip());
    }

    /**
     * Prepare input for validation
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim($this->name),
        ]);
    }
}