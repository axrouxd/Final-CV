<?php

namespace App\Services;

use App\Models\CvEmbedding;
use App\Models\Document;
use App\Models\DocumentAnalysis;
use App\Models\JobPosting;
use App\Models\Resume;
use App\Models\ResumeAnalysis;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class MLService
{
    protected string $mlApiUrl;

    public function __construct()
    {
        $this->mlApiUrl = config('services.ml.api_url', 'http://ml-api:5000');
    }

    /**
     * Procesar un documento con ML
     */
    public function processDocument(Document $document): void
    {
        try {
            $document->update(['is_processed' => false]);

            $fileContent = base64_encode(Storage::disk('local')->get($document->file_path));

            $response = Http::timeout(300)->post("{$this->mlApiUrl}/api/documents/process", [
                'document_id' => $document->id,
                'filename' => $document->original_filename,
                'mime_type' => $document->mime_type,
                'file_content' => $fileContent,
                'document_type' => $document->document_type,
            ]);

            if ($response->successful()) {
                $data = $response->json();

                DocumentAnalysis::create([
                    'document_id' => $document->id,
                    'analysis_type' => $data['analysis_type'] ?? 'general',
                    'extracted_text' => $data['extracted_text'] ?? null,
                    'document_category' => $data['category'] ?? null,
                    'classification_confidence' => $data['confidence'] ?? null,
                    'extracted_fields' => $data['extracted_fields'] ?? null,
                    'metadata' => $data['metadata'] ?? null,
                    'processing_status' => 'completed',
                ]);

                $document->update([
                    'is_processed' => true,
                    'metadata' => array_merge($document->metadata ?? [], $data['metadata'] ?? []),
                ]);
            } else {
                throw new \Exception('Error en API ML: ' . $response->body());
            }
        } catch (\Exception $e) {
            Log::error('Error procesando documento', [
                'document_id' => $document->id,
                'error' => $e->getMessage(),
            ]);

            DocumentAnalysis::create([
                'document_id' => $document->id,
                'analysis_type' => 'general',
                'processing_status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Procesar un CV con ML
     */
    public function processResume(Resume $resume, ?JobPosting $jobPosting = null): void
    {
        try {
            $resume->update(['status' => 'procesando', 'error_message' => null]);

            $fileContent = base64_encode(Storage::disk('local')->get($resume->file_path));

            // 1. Extraer texto y parsear con NER
            $response = Http::timeout(300)->post("{$this->mlApiUrl}/api/resumes/extract", [
                'resume_id' => $resume->id,
                'filename' => $resume->original_filename,
                'mime_type' => $resume->mime_type,
                'file_content' => $fileContent,
            ]);

            if ($response->successful()) {
                $data = $response->json();

                // 2. Estructurar y guardar datos
                $resume->update([
                    'extracted_data' => $data['extracted_data'] ?? null,
                    'skills' => $data['skills'] ?? [],
                    'experience' => $data['experience'] ?? [],
                    'education' => $data['education'] ?? [],
                    'experiencia_laboral' => $data['experiencia_laboral'] ?? [],
                    'idiomas' => $data['idiomas'] ?? [],
                    'contacto' => $data['contacto'] ?? [],
                    'summary' => $data['summary'] ?? $data['extracted_text'] ?? null,
                    'ml_score' => $data['initial_score'] ?? null,
                    'is_processed' => true,
                ]);

                // 3. Generar vector embebido (Sentence-BERT)
                $embeddingResponse = Http::timeout(30)->post("{$this->mlApiUrl}/embeddings/generate", [
                    'text' => $data['extracted_text'] ?? $data['summary'] ?? $resume->summary,
                ]);

                if ($embeddingResponse->successful()) {
                    $embeddingData = $embeddingResponse->json();
                    CvEmbedding::updateOrCreate(
                        ['resume_id' => $resume->id],
                        [
                            'embedding' => $embeddingData['embedding'],
                            'model' => $embeddingData['model'] ?? 'sentence-transformers/all-MiniLM-L6-v2',
                            'version' => $embeddingData['version'] ?? '1.0',
                        ]
                    );
                } else {
                    Log::warning('Error al generar embedding para CV', [
                        'resume_id' => $resume->id,
                        'response' => $embeddingResponse->body(),
                    ]);
                }

                // 4. Actualizar estado a procesado
                $resume->update(['status' => 'procesado']);

                // 5. Si hay una oferta, analizar el match
                if ($jobPosting) {
                    $this->analyzeResumeAgainstJob($resume, $jobPosting);
                }

                // 6. Disparar evento CVProcesado (el matchCount se calculará en el listener)
                event(new \App\Events\CVProcesado($resume, $jobPosting, 0));
            } else {
                throw new \Exception('Error en API ML: ' . $response->body());
            }
        } catch (\Exception $e) {
            Log::error('Error procesando CV', [
                'resume_id' => $resume->id,
                'error' => $e->getMessage(),
            ]);

            $resume->update([
                'status' => 'error',
                'error_message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Calcular similitud entre dos embeddings usando cosine similarity
     */
    public function calculateSimilarity(array $embedding1, array $embedding2): float
    {
        if (count($embedding1) !== count($embedding2)) {
            return 0.0;
        }

        $dotProduct = 0.0;
        $norm1 = 0.0;
        $norm2 = 0.0;

        for ($i = 0; $i < count($embedding1); $i++) {
            $dotProduct += $embedding1[$i] * $embedding2[$i];
            $norm1 += $embedding1[$i] * $embedding1[$i];
            $norm2 += $embedding2[$i] * $embedding2[$i];
        }

        $norm1 = sqrt($norm1);
        $norm2 = sqrt($norm2);

        if ($norm1 == 0 || $norm2 == 0) {
            return 0.0;
        }

        return $dotProduct / ($norm1 * $norm2);
    }

    /**
     * Analizar un CV contra una oferta de trabajo
     */
    public function analyzeResumeAgainstJob(Resume $resume, JobPosting $jobPosting): void
    {
        try {
            // Verificar si ya existe un análisis para este match
            $existingAnalysis = ResumeAnalysis::where('resume_id', $resume->id)
                ->where('job_posting_id', $jobPosting->id)
                ->first();

            if ($existingAnalysis && $existingAnalysis->processing_status === 'completed') {
                return; // Ya está procesado
            }

            if (!$existingAnalysis) {
                $existingAnalysis = ResumeAnalysis::create([
                    'resume_id' => $resume->id,
                    'job_posting_id' => $jobPosting->id,
                    'processing_status' => 'processing',
                ]);
            } else {
                $existingAnalysis->update(['processing_status' => 'processing']);
            }

            $response = Http::timeout(300)->post("{$this->mlApiUrl}/api/resumes/analyze", [
                'resume_data' => [
                    'skills' => $resume->skills ?? [],
                    'experience' => $resume->experience ?? [],
                    'education' => $resume->education ?? [],
                    'summary' => $resume->summary,
                ],
                'job_posting' => [
                    'required_skills' => $jobPosting->required_skills,
                    'preferred_skills' => $jobPosting->preferred_skills ?? [],
                    'min_experience_years' => $jobPosting->min_experience_years,
                    'education_level' => $jobPosting->education_level,
                    'description' => $jobPosting->description,
                ],
            ]);

            if ($response->successful()) {
                $data = $response->json();

                $existingAnalysis->update([
                    'overall_score' => $data['overall_score'] ?? 0,
                    'skills_match_score' => $data['skills_match_score'] ?? 0,
                    'experience_score' => $data['experience_score'] ?? 0,
                    'education_score' => $data['education_score'] ?? 0,
                    'skill_matches' => $data['skill_matches'] ?? [],
                    'missing_skills' => $data['missing_skills'] ?? [],
                    'strengths' => $data['strengths'] ?? [],
                    'weaknesses' => $data['weaknesses'] ?? [],
                    'recommendation' => $data['recommendation'] ?? null,
                    'processing_status' => 'completed',
                ]);

                // Actualizar el score general del CV si es el más alto
                if (!$resume->ml_score || $existingAnalysis->overall_score > $resume->ml_score) {
                    $resume->update(['ml_score' => $existingAnalysis->overall_score]);
                }
            } else {
                throw new \Exception('Error en API ML: ' . $response->body());
            }
        } catch (\Exception $e) {
            Log::error('Error analizando CV contra oferta', [
                'resume_id' => $resume->id,
                'job_posting_id' => $jobPosting->id,
                'error' => $e->getMessage(),
            ]);

            if (isset($existingAnalysis)) {
                $existingAnalysis->update([
                    'processing_status' => 'failed',
                    'error_message' => $e->getMessage(),
                ]);
            }
        }
    }
}

