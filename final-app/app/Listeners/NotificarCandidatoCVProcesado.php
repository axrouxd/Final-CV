<?php

namespace App\Listeners;

use App\Events\CVProcesado;
use App\Jobs\EjecutarMatchingJob;
use App\Jobs\EnviarEmailCandidatoCVProcesadoJob;
use App\Models\JobPosting;
use App\Services\MLService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class NotificarCandidatoCVProcesado implements ShouldQueue
{
    use InteractsWithQueue;

    protected MLService $mlService;

    public function __construct(MLService $mlService)
    {
        $this->mlService = $mlService;
    }

    /**
     * Handle the event.
     */
    public function handle(CVProcesado $event): void
    {
        $resume = $event->resume;
        Log::info("CV Procesado: {$resume->id}. Iniciando matching con ofertas activas.");

        $matchCount = 0;
        
        if ($resume->isProcesado() && $resume->embedding) {
            $activeJobPostings = JobPosting::where('status', 'publicada')
                ->where('is_active', true)
                ->with('embedding')
                ->get();

            foreach ($activeJobPostings as $jobPosting) {
                if ($jobPosting->embedding) {
                    $score = $this->mlService->calculateSimilarity(
                        $resume->embedding->embedding,
                        $jobPosting->embedding->embedding
                    );
                    
                    if ($score >= 0.8) { // Umbral de coincidencia
                        $matchCount++;
                        Log::info("Match encontrado", [
                            'resume_id' => $resume->id,
                            'job_posting_id' => $jobPosting->id,
                            'score' => $score,
                        ]);
                    }
                }
            }
        }

        // Disparar evento CVProcesado con el conteo de matches actualizado
        // El evento ya fue disparado, pero necesitamos actualizar el matchCount
        // para que el broadcast incluya el conteo correcto
        // Nota: Los eventos ShouldBroadcast se serializan, así que necesitamos
        // disparar un nuevo evento con los datos actualizados
        if ($matchCount > 0 || $resume->isProcesado()) {
            event(new \App\Events\CVProcesado($resume, $event->jobPosting, $matchCount));
        }

        // Enviar email de notificación
        if ($resume->user) {
            EnviarEmailCandidatoCVProcesadoJob::dispatch($resume, $matchCount);
        }

        // Disparar matching automático con ML
        EjecutarMatchingJob::dispatch($resume, null);

        Log::info("Matching completado para CV {$resume->id}. Coincidencias: {$matchCount}");
    }
}
