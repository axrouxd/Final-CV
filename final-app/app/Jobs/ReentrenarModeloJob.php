<?php

namespace App\Jobs;

use App\Models\Feedback;
use App\Models\Matching;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ReentrenarModeloJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The number of times the job may be attempted.
     */
    public int $tries = 3;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        // Prioridad normal, puede ejecutarse en background
        $this->onQueue('default');
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            $mlApiUrl = config('services.ml.api_url', 'http://ml-api:5000');
            
            Log::info('Iniciando reentrenamiento del modelo XGBoost');

            // 1. Cargar datos históricos + nuevos feedbacks
            $feedbacks = Feedback::where('procesado_para_reentrenamiento', false)
                ->with(['matching.resume', 'matching.jobPosting'])
                ->get();

            if ($feedbacks->count() < 50) {
                Log::info('Feedbacks insuficientes para reentrenar', [
                    'count' => $feedbacks->count(),
                    'min_required' => 50,
                ]);
                return;
            }

            // 2. Preparar datos para feature engineering
            $trainingData = $this->prepararDatosEntrenamiento($feedbacks);

            // 3. Enviar a API ML para reentrenamiento
            $response = Http::timeout(600)->post("{$mlApiUrl}/api/model/retrain", [
                'training_data' => $trainingData,
                'model_type' => 'xgboost',
                'version' => '2.1', // Nueva versión
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                // 4. Marcar feedbacks como procesados
                Feedback::where('procesado_para_reentrenamiento', false)
                    ->update(['procesado_para_reentrenamiento' => true]);

                // 5. Guardar métricas del modelo
                $metrics = [
                    'auc' => $data['auc'] ?? null,
                    'accuracy' => $data['accuracy'] ?? null,
                    'precision' => $data['precision'] ?? null,
                    'recall' => $data['recall'] ?? null,
                    'f1_score' => $data['f1_score'] ?? null,
                    'version' => $data['version'] ?? '2.1',
                    'trained_at' => now()->toDateTimeString(),
                    'training_samples' => count($trainingData),
                ];

                // Guardar en cache o base de datos (por ahora en cache)
                cache()->put('ml_model_metrics', $metrics, now()->addDays(30));

                Log::info('Modelo reentrenado exitosamente', [
                    'version' => $metrics['version'],
                    'auc' => $metrics['auc'],
                    'training_samples' => $metrics['training_samples'],
                ]);

                // 6. Notificar admin
                event(new \App\Events\ModeloReentrenado($metrics));

            } else {
                throw new \Exception('Error en API ML: ' . $response->body());
            }
        } catch (\Exception $e) {
            Log::error('Error reentrenando modelo', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            throw $e;
        }
    }

    /**
     * Preparar datos de entrenamiento desde feedbacks
     */
    private function prepararDatosEntrenamiento($feedbacks): array
    {
        $trainingData = [];

        foreach ($feedbacks as $feedback) {
            $matching = $feedback->matching;
            
            if (!$matching->features) {
                continue; // Saltar si no hay features
            }

            // Features del matching original
            $features = $matching->features;
            
            // Label: 1 si contratado, 0 si rechazado, 0.5 si entrevistado (neutral)
            $label = match($feedback->resultado) {
                'contratado' => 1,
                'rechazado' => 0,
                'entrevistado' => 0.5,
                default => 0.5,
            };

            $trainingData[] = [
                'features' => $features,
                'label' => $label,
                'matching_id' => $matching->id,
                'feedback_id' => $feedback->id,
            ];
        }

        return $trainingData;
    }
}
