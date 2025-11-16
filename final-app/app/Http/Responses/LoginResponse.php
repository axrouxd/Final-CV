<?php

namespace App\Http\Responses;

use Illuminate\Http\Request;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use Symfony\Component\HttpFoundation\Response;

class LoginResponse implements LoginResponseContract
{
    /**
     * Create an HTTP response that represents the object.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function toResponse($request): Response
    {
        $user = $request->user();
        
        if (!$user) {
            return redirect()->route('login');
        }

        // Redirigir según el rol
        $redirectTo = match ($user->role) {
            'ciudadano' => '/dashboard',
            'reclutador' => '/dashboard',
            'operador' => '/dashboard/operador',
            'admin' => '/dashboard/admin',
            default => '/dashboard',
        };

        return redirect()->intended($redirectTo);
    }
}

