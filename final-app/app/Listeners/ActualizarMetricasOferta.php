<?php

namespace App\Listeners;

use App\Events\CandidatoContactado;
use App\Jobs\EnviarEmailCandidatoContactadoJob;
use App\Models\Actividad;
use App\Models\Matching;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class ActualizarMetricasOferta implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Handle the event.
     */
    public function handle(CandidatoContactado $event): void
    {
        $matching = $event->matching;
        $jobPosting = $matching->jobPosting;

        try {
            // Calcular métricas de la oferta
            $totalMatchings = Matching::where('job_posting_id', $jobPosting->id)->count();
            $totalContactados = Matching::where('job_posting_id', $jobPosting->id)
                ->whereIn('estado', ['contactado', 'revisado', 'aceptado'])
                ->count();

            // Calcular response_rate (tasa de respuesta)
            $responseRate = $totalMatchings > 0 
                ? ($totalContactados / $totalMatchings) * 100 
                : 0;

            // Guardar métricas en metadata de la oferta (o crear tabla de métricas)
            $metadata = $jobPosting->ml_metadata ?? [];
            $metadata['metrics'] = [
                'total_matchings' => $totalMatchings,
                'total_contactados' => $totalContactados,
                'response_rate' => round($responseRate, 2),
                'updated_at' => now()->toDateTimeString(),
            ];

            $jobPosting->update(['ml_metadata' => $metadata]);

            Log::info('Métricas de oferta actualizadas', [
                'job_posting_id' => $jobPosting->id,
                'response_rate' => $responseRate,
                'total_contactados' => $totalContactados,
                'total_matchings' => $totalMatchings,
            ]);
        } catch (\Exception $e) {
            Log::error('Error actualizando métricas de oferta', [
                'job_posting_id' => $jobPosting->id,
                'error' => $e->getMessage(),
            ]);
        }

        // Enviar email al candidato
        EnviarEmailCandidatoContactadoJob::dispatch(
            $matching,
            $event->usuario,
            $event->mensajePersonalizado
        );
    }
}
