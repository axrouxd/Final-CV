<?php

namespace App\Listeners;

use App\Events\ModeloReentrenado;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class NotificarAdminModeloReentrenado implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Handle the event.
     */
    public function handle(ModeloReentrenado $event): void
    {
        $metrics = $event->metrics;
        
        // Obtener usuarios admin
        $admins = User::where('role', 'admin')->get();
        
        foreach ($admins as $admin) {
            try {
                Mail::send('emails.modelo-reentrenado', [
                    'metrics' => $metrics,
                    'admin' => $admin,
                ], function ($message) use ($admin, $metrics) {
                    $auc = $metrics['auc'] ?? 'N/A';
                    $message->to($admin->email, $admin->name)
                            ->subject("Modelo actualizado - AUC: {$auc}");
                });

                Log::info('Notificación de modelo reentrenado enviada a admin', [
                    'admin_id' => $admin->id,
                    'auc' => $metrics['auc'] ?? null,
                ]);
            } catch (\Exception $e) {
                Log::error('Error enviando notificación de modelo reentrenado', [
                    'admin_id' => $admin->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        Log::info('Modelo reentrenado - Notificaciones enviadas', [
            'auc' => $metrics['auc'] ?? null,
            'version' => $metrics['version'] ?? null,
            'admins_notificados' => $admins->count(),
        ]);
    }
}
