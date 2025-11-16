<?php

namespace App\Listeners;

use App\Events\MatchingAltoScore;
use App\Jobs\EnviarEmailEmpresaMatchingJob;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class NotificarEmpresaMatching implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Handle the event.
     */
    public function handle(MatchingAltoScore $event): void
    {
        $matching = $event->matching;
        $jobPosting = $matching->jobPosting;
        
        // Obtener usuarios de la empresa para enviar emails
        $empresa = $jobPosting->user->empresa;
        
        if ($empresa) {
            // Enviar email a los usuarios de la empresa
            $usuarios = $empresa->usuarios()->where('role', 'reclutador')->get();
            
            foreach ($usuarios as $usuario) {
                EnviarEmailEmpresaMatchingJob::dispatch($matching, $usuario);
            }
            
            Log::info('Notificación de matching enviada a empresa', [
                'empresa_id' => $empresa->id,
                'matching_id' => $matching->id,
                'usuarios_notificados' => $usuarios->count(),
            ]);
        }

        // El WebSocket se maneja automáticamente por el evento ShouldBroadcast
    }
}
