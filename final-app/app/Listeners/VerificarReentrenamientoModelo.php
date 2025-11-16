<?php

namespace App\Listeners;

use App\Events\FeedbackRecibido;
use App\Jobs\ReentrenarModeloJob;
use App\Models\Feedback;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class VerificarReentrenamientoModelo implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Handle the event.
     */
    public function handle(FeedbackRecibido $event): void
    {
        // Contar feedbacks no procesados
        $feedbacksNoProcesados = Feedback::where('procesado_para_reentrenamiento', false)->count();

        Log::info('Verificando reentrenamiento del modelo', [
            'feedbacks_no_procesados' => $feedbacksNoProcesados,
            'umbral' => 50,
        ]);

        // Si hay más de 50 feedbacks nuevos, disparar reentrenamiento
        if ($feedbacksNoProcesados >= 50) {
            Log::info('Disparando reentrenamiento del modelo', [
                'feedbacks_count' => $feedbacksNoProcesados,
            ]);

            ReentrenarModeloJob::dispatch();
        }
    }
}
