<?php

namespace App\Jobs;

use App\Events\MatchingAltoScore;
use App\Models\JobPosting;
use App\Models\Matching;
use App\Models\Resume;
use App\Services\MLService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class EjecutarMatchingJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public ?Resume $resume;
    public ?JobPosting $jobPosting;

    /**
     * Create a new job instance.
     * Si se pasa solo resume, matchea contra todas las ofertas activas
     * Si se pasa solo jobPosting, matchea contra todos los CVs procesados
     * Si se pasan ambos, matchea solo ese par
     */
    public function __construct(?Resume $resume = null, ?JobPosting $jobPosting = null)
    {
        $this->resume = $resume;
        $this->jobPosting = $jobPosting;
    }

    /**
     * Execute the job.
     */
    public function handle(MLService $mlService): void
    {
        try {
            if ($this->resume && $this->jobPosting) {
                // Matching específico: CV vs Oferta
                $this->ejecutarMatching($this->resume, $this->jobPosting, $mlService);
            } elseif ($this->resume) {
                // Matching de un CV contra todas las ofertas activas
                $jobPostings = JobPosting::where('status', 'publicada')
                    ->where('is_active', true)
                    ->with('embedding')
                    ->get();

                foreach ($jobPostings as $jobPosting) {
                    $this->ejecutarMatching($this->resume, $jobPosting, $mlService);
                }
            } elseif ($this->jobPosting) {
                // Matching de una oferta contra todos los CVs procesados
                $resumes = Resume::where('status', 'procesado')
                    ->with('embedding')
                    ->get();

                foreach ($resumes as $resume) {
                    $this->ejecutarMatching($resume, $this->jobPosting, $mlService);
                }
            }
        } catch (\Exception $e) {
            Log::error('Error ejecutando matching', [
                'resume_id' => $this->resume?->id,
                'job_posting_id' => $this->jobPosting?->id,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Ejecutar matching entre un CV y una oferta
     */
    private function ejecutarMatching(Resume $resume, JobPosting $jobPosting, MLService $mlService): void
    {
        // Verificar que ambos tengan embeddings
        if (!$resume->embedding || !$jobPosting->embedding) {
            Log::warning('Matching omitido: faltan embeddings', [
                'resume_id' => $resume->id,
                'job_posting_id' => $jobPosting->id,
            ]);
            return;
        }

        // 1. Calcular similitud coseno
        $similarityScore = $mlService->calculateSimilarity(
            $resume->embedding->embedding,
            $jobPosting->embedding->embedding
        );

        // 2. Aplicar filtros rígidos
        $filtrosAplicados = $this->aplicarFiltrosRigidos($resume, $jobPosting);
        if (!$filtrosAplicados['pasa']) {
            Log::info('Matching rechazado por filtros rígidos', [
                'resume_id' => $resume->id,
                'job_posting_id' => $jobPosting->id,
                'filtros' => $filtrosAplicados,
            ]);
            return;
        }

        // 3. Calcular features para XGBoost
        $features = $this->calcularFeatures($resume, $jobPosting, $similarityScore);

        // 4. Obtener score de XGBoost (probabilidad de contratación)
        $mlScore = $this->obtenerScoreXGBoost($features);

        // 5. Calcular score final: 0.7 * similarity + 0.3 * ML_score
        $finalScore = (0.7 * $similarityScore) + (0.3 * ($mlScore ?? 0.5));

        // 6. Guardar matching
        $matching = Matching::updateOrCreate(
            [
                'resume_id' => $resume->id,
                'job_posting_id' => $jobPosting->id,
            ],
            [
                'similarity_score' => $similarityScore,
                'ml_score' => $mlScore,
                'final_score' => $finalScore,
                'estado' => 'pendiente',
                'filtros_aplicados' => $filtrosAplicados,
                'features' => $features,
                'metadata' => [
                    'candidate_name' => $resume->candidate_name,
                    'job_title' => $jobPosting->title,
                    'created_at' => now()->toDateTimeString(),
                ],
            ]
        );

        Log::info('Matching ejecutado', [
            'matching_id' => $matching->id,
            'resume_id' => $resume->id,
            'job_posting_id' => $jobPosting->id,
            'similarity_score' => $similarityScore,
            'ml_score' => $mlScore,
            'final_score' => $finalScore,
        ]);

        // 7. Si score > 0.75, notificar a empresa
        if ($finalScore >= 0.75) {
            event(new MatchingAltoScore($matching));
        }
    }

    /**
     * Aplicar filtros rígidos (ubicación, salario, disponibilidad)
     */
    private function aplicarFiltrosRigidos(Resume $resume, JobPosting $jobPosting): array
    {
        $filtros = [
            'ubicacion' => true,
            'salario' => true,
            'disponibilidad' => true,
        ];

        // Filtro de ubicación (si la oferta requiere ubicación específica)
        if ($jobPosting->ciudad && $resume->contacto) {
            $ciudadCV = strtolower($resume->contacto['ciudad'] ?? '');
            $ciudadOferta = strtolower($jobPosting->ciudad);
            
            // Si la oferta es remota, siempre pasa
            if ($jobPosting->modalidad !== 'remoto' && $ciudadCV && $ciudadCV !== $ciudadOferta) {
                $filtros['ubicacion'] = false;
            }
        }

        // Filtro de salario (si el CV tiene expectativa salarial y la oferta tiene rango)
        if ($resume->contacto && isset($resume->contacto['expectativa_salarial'])) {
            $expectativa = $resume->contacto['expectativa_salarial'];
            
            if ($jobPosting->salary_max && $expectativa > $jobPosting->salary_max * 1.2) {
                // Si la expectativa es más del 20% superior al máximo, rechazar
                $filtros['salario'] = false;
            }
        }

        // Filtro de disponibilidad (si la oferta tiene fecha límite y el CV fue subido después)
        if ($jobPosting->closing_date && $resume->created_at > $jobPosting->closing_date) {
            $filtros['disponibilidad'] = false;
        }

        return [
            'pasa' => $filtros['ubicacion'] && $filtros['salario'] && $filtros['disponibilidad'],
            'detalles' => $filtros,
        ];
    }

    /**
     * Calcular features para XGBoost
     */
    private function calcularFeatures(Resume $resume, JobPosting $jobPosting, float $similarityScore): array
    {
        // Calcular años de experiencia total
        $anosExperiencia = 0;
        if ($resume->experiencia_laboral) {
            foreach ($resume->experiencia_laboral as $exp) {
                $inicio = $exp['fecha_inicio'] ?? null;
                $fin = $exp['fecha_fin'] ?? 'actual';
                
                if ($inicio) {
                    $inicioDate = \Carbon\Carbon::parse($inicio);
                    $finDate = $fin === 'actual' ? now() : \Carbon\Carbon::parse($fin);
                    $anosExperiencia += $inicioDate->diffInYears($finDate);
                }
            }
        }

        // Calcular habilidades faltantes
        $skillsCV = array_map('strtolower', $resume->skills ?? []);
        $skillsRequeridas = array_map('strtolower', $jobPosting->required_skills ?? []);
        $skillsFaltantes = array_diff($skillsRequeridas, $skillsCV);
        $ratioSkillsFaltantes = count($skillsRequeridas) > 0 
            ? count($skillsFaltantes) / count($skillsRequeridas) 
            : 0;

        // Nivel educativo (simplificado: 1=secundaria, 2=tecnica, 3=universitaria, 4=postgrado)
        $nivelEducativo = 1;
        if ($resume->education) {
            foreach ($resume->education as $edu) {
                $titulo = strtolower($edu['titulo'] ?? '');
                if (str_contains($titulo, 'doctor') || str_contains($titulo, 'phd')) {
                    $nivelEducativo = 4;
                    break;
                } elseif (str_contains($titulo, 'maestria') || str_contains($titulo, 'master')) {
                    $nivelEducativo = max($nivelEducativo, 3);
                } elseif (str_contains($titulo, 'universidad') || str_contains($titulo, 'universitario')) {
                    $nivelEducativo = max($nivelEducativo, 3);
                } elseif (str_contains($titulo, 'tecnico') || str_contains($titulo, 'tecnica')) {
                    $nivelEducativo = max($nivelEducativo, 2);
                }
            }
        }

        return [
            'similarity_score' => $similarityScore,
            'anos_experiencia' => $anosExperiencia,
            'anos_experiencia_requeridos' => $jobPosting->min_experience_years ?? 0,
            'ratio_skills_faltantes' => $ratioSkillsFaltantes,
            'nivel_educativo' => $nivelEducativo,
            'nivel_educativo_requerido' => $this->mapearNivelEducativo($jobPosting->education_level ?? ''),
            'num_skills_cv' => count($skillsCV),
            'num_skills_requeridas' => count($skillsRequeridas),
            'num_skills_match' => count($skillsRequeridas) - count($skillsFaltantes),
        ];
    }

    /**
     * Mapear nivel educativo de texto a número
     */
    private function mapearNivelEducativo(?string $nivel): int
    {
        if (!$nivel) return 1;
        
        $nivelLower = strtolower($nivel);
        if (str_contains($nivelLower, 'postgrado') || str_contains($nivelLower, 'doctorado')) {
            return 4;
        } elseif (str_contains($nivelLower, 'universitario') || str_contains($nivelLower, 'universidad')) {
            return 3;
        } elseif (str_contains($nivelLower, 'tecnico') || str_contains($nivelLower, 'tecnica')) {
            return 2;
        }
        return 1;
    }

    /**
     * Obtener score de XGBoost desde API ML
     */
    private function obtenerScoreXGBoost(array $features): ?float
    {
        try {
            $mlApiUrl = config('services.ml.api_url', 'http://ml-api:5000');
            
            $response = Http::timeout(30)->post("{$mlApiUrl}/api/matching/predict", [
                'features' => $features,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return $data['probability'] ?? $data['score'] ?? null;
            }

            Log::warning('Error obteniendo score XGBoost', [
                'response' => $response->body(),
            ]);
            return null;
        } catch (\Exception $e) {
            Log::warning('Excepción obteniendo score XGBoost', [
                'error' => $e->getMessage(),
            ]);
            return null;
        }
    }
}
