<?php

namespace App\Listeners;

use App\Events\OfertaPublicada;
use App\Jobs\EjecutarMatchingJob;
use App\Jobs\EnviarEmailCandidatoOfertaJob;
use App\Models\Resume;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class NotificarCandidatosOferta implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Handle the event.
     */
    public function handle(OfertaPublicada $event): void
    {
        $jobPosting = $event->jobPosting;
        
        // Esperar a que el embedding esté listo (el job ProcesarOfertaMLJob debe ejecutarse primero)
        // Por ahora, buscamos candidatos basándonos en skills match
        
        $candidatos = $this->buscarCandidatosMatch($jobPosting);
        
        foreach ($candidatos as $candidato) {
            try {
                // Enviar email
                EnviarEmailCandidatoOfertaJob::dispatch($candidato, $jobPosting);
                
                // TODO: Enviar notificación WebSocket
                // $this->enviarNotificacionWebSocket($candidato, $jobPosting);
                
                Log::info('Candidato notificado de nueva oferta', [
                    'candidato_email' => $candidato->candidate_email,
                    'job_posting_id' => $jobPosting->id,
                    'job_title' => $jobPosting->title,
                ]);
            } catch (\Exception $e) {
                Log::error('Error notificando candidato', [
                    'candidato_email' => $candidato->candidate_email,
                    'error' => $e->getMessage(),
                ]);
            }
        }
        
        // Disparar matching automático con ML
        // Esperar un poco para que el embedding esté listo (el job ProcesarOfertaMLJob debe ejecutarse primero)
        EjecutarMatchingJob::dispatch(null, $jobPosting)->delay(now()->addSeconds(10));
        
        Log::info('Proceso de notificación completado', [
            'job_posting_id' => $jobPosting->id,
            'candidatos_notificados' => count($candidatos),
        ]);
    }

    /**
     * Buscar candidatos con match > 0.8
     */
    private function buscarCandidatosMatch($jobPosting): array
    {
        $requiredSkills = $jobPosting->required_skills ?? [];
        
        if (empty($requiredSkills)) {
            return [];
        }
        
        // Buscar CVs que tengan al menos el 80% de las habilidades requeridas
        $minSkillsMatch = max(1, ceil(count($requiredSkills) * 0.8));
        
        $candidatos = Resume::where('is_processed', true)
            ->whereNotNull('skills')
            ->get()
            ->filter(function ($resume) use ($requiredSkills, $minSkillsMatch) {
                $resumeSkills = $resume->skills ?? [];
                
                // Calcular match de habilidades
                $matchingSkills = array_intersect(
                    array_map('strtolower', $requiredSkills),
                    array_map('strtolower', $resumeSkills)
                );
                
                $matchCount = count($matchingSkills);
                $matchRatio = $matchCount / max(1, count($requiredSkills));
                
                // Retornar si match > 0.8
                return $matchRatio >= 0.8;
            });
        
        return $candidatos->toArray();
    }

    /**
     * Enviar notificación WebSocket (TODO: implementar cuando se configure broadcasting)
     */
    private function enviarNotificacionWebSocket($candidato, $jobPosting): void
    {
        // TODO: Implementar cuando se configure Laravel Echo, Pusher o similar
        // Por ahora, solo logueamos
        Log::info('WebSocket notification preparada', [
            'candidato_email' => $candidato->candidate_email,
            'job_posting_id' => $jobPosting->id,
        ]);
    }
}
