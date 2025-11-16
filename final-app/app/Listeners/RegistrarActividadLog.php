<?php

namespace App\Listeners;

use App\Events\EmpresaRegistrada;
use App\Events\UsuarioRegistrado;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class RegistrarActividadLog implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(UsuarioRegistrado|EmpresaRegistrada $event): void
    {
        if ($event instanceof UsuarioRegistrado) {
            Log::info('Usuario registrado', [
                'user_id' => $event->user->id,
                'email' => $event->user->email,
                'role' => $event->user->role,
                'timestamp' => now(),
            ]);
        } elseif ($event instanceof EmpresaRegistrada) {
            Log::info('Empresa registrada', [
                'empresa_id' => $event->empresa->id,
                'ruc' => $event->empresa->ruc,
                'razon_social' => $event->empresa->razon_social,
                'user_id' => $event->user->id,
                'timestamp' => now(),
            ]);
        }
    }
}
