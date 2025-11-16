<?php

namespace App\Actions\Fortify;

use App\Events\UsuarioLogeado;
use App\Models\Ciudadano;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Fortify;

class AuthenticateUser
{
    /**
     * Validate and authenticate the user.
     * Debe devolver User o null, no RedirectResponse
     */
    public function __invoke(Request $request): ?User
    {
        $credentials = $request->only([Fortify::username(), 'password']);

        // Determinar si el login es por DNI o Email
        $loginField = $this->determineLoginField($credentials[Fortify::username()]);
        
        // Buscar usuario por DNI o Email
        $user = $this->findUser($loginField, $credentials[Fortify::username()]);

        if (!$user) {
            return null;
        }

        // Verificar si la cuenta está bloqueada
        if ($user->isLocked()) {
            throw ValidationException::withMessages([
                Fortify::username() => ['Tu cuenta ha sido bloqueada temporalmente. Intenta más tarde.'],
            ]);
        }

        // Verificar contraseña
        if (!Hash::check($credentials['password'], $user->password)) {
            $this->handleFailedLogin($user);
            return null;
        }

        // Login exitoso - actualizar datos del usuario
        $user->update([
            'failed_login_attempts' => 0,
            'locked_until' => null,
            'last_login_at' => now(),
        ]);

        // Guardar el rol en la sesión para redirección
        $request->session()->put('user_role', $user->role);

        // Disparar evento después de la autenticación (Fortify lo hará)
        // Usaremos un listener para esto

        return $user;
    }

    /**
     * Determinar si el login es por DNI o Email
     */
    private function determineLoginField(string $input): string
    {
        // Si es un número de 8 dígitos, asumimos que es DNI
        if (preg_match('/^[0-9]{8}$/', $input)) {
            return 'dni';
        }
        
        // Si contiene @, es email
        if (str_contains($input, '@')) {
            return 'email';
        }

        // Por defecto, intentar como email
        return 'email';
    }

    /**
     * Buscar usuario por DNI o Email
     */
    private function findUser(string $field, string $value): ?User
    {
        if ($field === 'dni') {
            $ciudadano = Ciudadano::where('dni', $value)->first();
            return $ciudadano ? $ciudadano->user : null;
        }

        return User::where('email', $value)->first();
    }

    /**
     * Manejar intento de login fallido
     */
    private function handleFailedLogin(User $user): void
    {
        $user->increment('failed_login_attempts');

        // Si tiene 5 o más intentos fallidos, bloquear por 30 minutos
        if ($user->failed_login_attempts >= 5) {
            $user->update([
                'locked_until' => now()->addMinutes(30),
            ]);
        }
    }

}

