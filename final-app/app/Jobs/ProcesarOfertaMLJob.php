<?php

namespace App\Jobs;

use App\Models\JobPosting;
use App\Models\OfertaEmbedding;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ProcesarOfertaMLJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public JobPosting $jobPosting
    ) {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            $mlApiUrl = config('services.ml.api_url', 'http://ml-api:5000');
            
            // 1. Procesar con NLP (HuggingFace zero-shot classification)
            $nlpResult = $this->procesarNLP($mlApiUrl);
            
            // 2. Generar embedding (Sentence-BERT)
            $embedding = $this->generarEmbedding($mlApiUrl);
            
            // 3. Asignar categoría ONET/ESCO
            $categorizacion = $this->categorizarOferta($mlApiUrl);
            
            // 4. Actualizar la oferta con los datos procesados
            $this->jobPosting->update([
                'nivel' => $nlpResult['nivel'] ?? null,
                'soft_skills' => $nlpResult['soft_skills'] ?? [],
                'onet_code' => $categorizacion['onet_code'] ?? null,
                'esco_code' => $categorizacion['esco_code'] ?? null,
                'ml_metadata' => [
                    'nlp_result' => $nlpResult,
                    'categorizacion' => $categorizacion,
                    'processed_at' => now()->toIso8601String(),
                ],
            ]);
            
            // 5. Guardar embedding
            OfertaEmbedding::updateOrCreate(
                ['job_posting_id' => $this->jobPosting->id],
                [
                    'embedding' => $embedding,
                    'model' => 'sentence-transformers/all-MiniLM-L6-v2',
                    'version' => '1.0',
                ]
            );
            
            // 6. Indexar en Elasticsearch (si está configurado)
            $this->indexarEnElasticsearch();
            
            Log::info('Oferta procesada exitosamente', [
                'job_posting_id' => $this->jobPosting->id,
                'title' => $this->jobPosting->title,
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error procesando oferta con ML', [
                'job_posting_id' => $this->jobPosting->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            // No fallar el job, solo loguear el error
            // La oferta se publica aunque falle el procesamiento ML
        }
    }

    /**
     * Procesar oferta con NLP usando HuggingFace
     */
    private function procesarNLP(string $apiUrl): array
    {
        try {
            $response = Http::timeout(30)->post("{$apiUrl}/nlp/classify", [
                'text' => $this->jobPosting->description,
                'candidate_labels' => [
                    'junior', 'mid', 'senior',
                    'remoto', 'presencial', 'hibrido',
                    'comunicación', 'trabajo en equipo', 'liderazgo', 'adaptabilidad',
                    'creatividad', 'resolución de problemas', 'empatía', 'proactividad',
                ],
            ]);
            
            if ($response->successful()) {
                $data = $response->json();
                
                // Extraer nivel
                $nivel = null;
                if (isset($data['labels'])) {
                    foreach (['senior', 'mid', 'junior'] as $n) {
                        if (in_array($n, $data['labels'])) {
                            $nivel = $n;
                            break;
                        }
                    }
                }
                
                // Extraer soft skills
                $softSkills = [];
                $softSkillsLabels = [
                    'comunicación', 'trabajo en equipo', 'liderazgo', 'adaptabilidad',
                    'creatividad', 'resolución de problemas', 'empatía', 'proactividad',
                ];
                
                if (isset($data['scores']) && isset($data['labels'])) {
                    foreach ($data['labels'] as $idx => $label) {
                        if (in_array($label, $softSkillsLabels) && 
                            isset($data['scores'][$idx]) && 
                            $data['scores'][$idx] > 0.5) {
                            $softSkills[] = $label;
                        }
                    }
                }
                
                return [
                    'nivel' => $nivel,
                    'soft_skills' => $softSkills,
                    'raw_response' => $data,
                ];
            }
        } catch (\Exception $e) {
            Log::warning('Error en procesamiento NLP', ['error' => $e->getMessage()]);
        }
        
        return ['nivel' => null, 'soft_skills' => []];
    }

    /**
     * Generar embedding usando Sentence-BERT
     */
    private function generarEmbedding(string $apiUrl): array
    {
        try {
            $text = sprintf(
                "%s. %s. Habilidades: %s",
                $this->jobPosting->title,
                $this->jobPosting->description,
                implode(', ', $this->jobPosting->required_skills ?? [])
            );
            
            $response = Http::timeout(30)->post("{$apiUrl}/embeddings/generate", [
                'text' => $text,
                'model' => 'sentence-transformers/all-MiniLM-L6-v2',
            ]);
            
            if ($response->successful()) {
                $data = $response->json();
                return $data['embedding'] ?? [];
            }
        } catch (\Exception $e) {
            Log::warning('Error generando embedding', ['error' => $e->getMessage()]);
        }
        
        // Retornar embedding vacío si falla
        return array_fill(0, 384, 0.0);
    }

    /**
     * Categorizar oferta usando ONET/ESCO
     */
    private function categorizarOferta(string $apiUrl): array
    {
        try {
            $response = Http::timeout(30)->post("{$apiUrl}/categorize", [
                'title' => $this->jobPosting->title,
                'description' => $this->jobPosting->description,
                'skills' => $this->jobPosting->required_skills ?? [],
            ]);
            
            if ($response->successful()) {
                $data = $response->json();
                return [
                    'onet_code' => $data['onet_code'] ?? null,
                    'esco_code' => $data['esco_code'] ?? null,
                ];
            }
        } catch (\Exception $e) {
            Log::warning('Error categorizando oferta', ['error' => $e->getMessage()]);
        }
        
        return ['onet_code' => null, 'esco_code' => null];
    }

    /**
     * Indexar oferta en Elasticsearch
     */
    private function indexarEnElasticsearch(): void
    {
        try {
            // Verificar si Elasticsearch está configurado
            $elasticsearchHost = config('services.elasticsearch.host');
            
            if (!$elasticsearchHost) {
                Log::info('Elasticsearch no configurado, saltando indexación', [
                    'job_posting_id' => $this->jobPosting->id,
                ]);
                return;
            }

            $indexName = config('services.elasticsearch.index', 'job_postings');
            
            $document = [
                'id' => $this->jobPosting->id,
                'title' => $this->jobPosting->title,
                'description' => $this->jobPosting->description,
                'required_skills' => $this->jobPosting->required_skills ?? [],
                'preferred_skills' => $this->jobPosting->preferred_skills ?? [],
                'location' => $this->jobPosting->location,
                'modalidad' => $this->jobPosting->modalidad,
                'ciudad' => $this->jobPosting->ciudad,
                'employment_type' => $this->jobPosting->employment_type,
                'nivel' => $this->jobPosting->nivel,
                'status' => $this->jobPosting->status,
                'created_at' => $this->jobPosting->created_at->toIso8601String(),
                'updated_at' => $this->jobPosting->updated_at->toIso8601String(),
            ];

            // Usar Http para enviar a Elasticsearch
            $response = Http::timeout(10)->put("{$elasticsearchHost}/{$indexName}/_doc/{$this->jobPosting->id}", $document);
            
            if ($response->successful()) {
                Log::info('Oferta indexada en Elasticsearch', [
                    'job_posting_id' => $this->jobPosting->id,
                    'index' => $indexName,
                ]);
            } else {
                Log::warning('Error al indexar oferta en Elasticsearch', [
                    'job_posting_id' => $this->jobPosting->id,
                    'response' => $response->body(),
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Excepción al indexar en Elasticsearch', [
                'job_posting_id' => $this->jobPosting->id,
                'error' => $e->getMessage(),
            ]);
            // No fallar el job si Elasticsearch falla
        }
    }
}
