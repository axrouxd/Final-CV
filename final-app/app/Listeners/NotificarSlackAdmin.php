<?php

namespace App\Listeners;

use App\Events\EmpresaRegistrada;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class NotificarSlackAdmin implements ShouldQueue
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
    public function handle(EmpresaRegistrada $event): void
    {
        // Log de la nueva empresa registrada
        Log::info('Nueva empresa registrada', [
            'empresa_id' => $event->empresa->id,
            'ruc' => $event->empresa->ruc,
            'razon_social' => $event->empresa->razon_social,
            'sector' => $event->empresa->sector,
            'user_id' => $event->user->id,
            'timestamp' => now(),
        ]);

        // TODO: Integrar con Slack webhook si está configurado
        // $webhookUrl = config('services.slack.webhook_url');
        // if ($webhookUrl) {
        //     Http::post($webhookUrl, [
        //         'text' => "Nueva empresa registrada: {$event->empresa->razon_social} (RUC: {$event->empresa->ruc})"
        //     ]);
        // }
    }
}
