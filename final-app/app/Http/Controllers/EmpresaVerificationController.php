<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class EmpresaVerificationController extends Controller
{
    /**
     * Verificar el email de la empresa
     */
    public function verify(Request $request, $id)
    {
        $empresa = Empresa::findOrFail($id);
        
        // Verificar que la URL firmada sea válida
        if (!$request->hasValidSignature()) {
            abort(403, 'El enlace de verificación ha expirado o no es válido.');
        }

        // Verificar el token (el token viene en la URL firmada)
        $token = $request->query('token');
        if (!$token) {
            abort(403, 'El token de verificación no es válido.');
        }
        
        // Verificar el hash del token
        $tokenHash = hash('sha256', $token);
        if ($tokenHash !== $empresa->email_verification_token) {
            abort(403, 'El token de verificación no es válido.');
        }

        // Si ya está verificada, redirigir con mensaje
        if ($empresa->hasVerifiedEmail()) {
            return redirect()->route('login')
                ->with('status', 'Tu empresa ya ha sido verificada. Puedes iniciar sesión.');
        }

        // Marcar como verificada
        $empresa->markEmailAsVerified();

        // También marcar el usuario asociado como verificado
        $user = $empresa->usuarios()->first();
        if ($user && !$user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
        }

        return redirect()->route('login')
            ->with('status', 'Tu empresa ha sido verificada exitosamente. Puedes iniciar sesión.');
    }
}

