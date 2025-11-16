<?php

namespace App\Jobs;

use App\Models\JobPosting;
use App\Models\Resume;
use App\Services\MLService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessResumeJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The number of times the job may be attempted.
     */
    public int $tries = 3;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public Resume $resume,
        public ?JobPosting $jobPosting = null
    ) {
        // Prioridad alta para procesamiento rápido
        $this->onQueue('high');
    }

    /**
     * Execute the job.
     */
    public function handle(MLService $mlService): void
    {
        try {
            Log::info('Iniciando procesamiento de CV', [
                'resume_id' => $this->resume->id,
                'user_id' => $this->resume->user_id,
            ]);

            // Usar MLService para procesar el CV
            // El servicio maneja todo: extracción, parsing NER, embeddings, y dispara el evento
            $mlService->processResume($this->resume, $this->jobPosting);
            
            Log::info('CV procesado exitosamente', [
                'resume_id' => $this->resume->id,
                'user_id' => $this->resume->user_id,
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error procesando CV en job', [
                'resume_id' => $this->resume->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            // El MLService ya actualiza el estado a error, pero lo hacemos aquí también por seguridad
            if ($this->resume->fresh()->status !== 'error') {
                $this->resume->update([
                    'status' => 'error',
                    'error_message' => $e->getMessage(),
                ]);
            }
            
            throw $e; // Re-lanzar para que el job falle y se reintente
        }
    }
}


