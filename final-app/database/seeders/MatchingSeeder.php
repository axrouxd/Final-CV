<?php

namespace Database\Seeders;

use App\Models\Matching;
use App\Models\Resume;
use App\Models\ResumeAnalysis;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MatchingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::transaction(function () {
            // Obtener análisis completados
            $analyses = ResumeAnalysis::where('processing_status', 'completed')
                ->with(['resume', 'jobPosting'])
                ->get();

            if ($analyses->isEmpty()) {
                $this->command->warn('⚠️ No se encontraron análisis de CVs. Ejecuta ResumeAnalysisSeeder primero.');
                return;
            }

            foreach ($analyses as $analysis) {
                // Convertir overall_score (0-100) a decimal (0-1)
                $similarityScore = $analysis->overall_score / 100;
                
                // Usar el ml_score del resume si está disponible, sino calcular basado en similarity
                $mlScore = $analysis->resume->ml_score ?? ($similarityScore * 0.9);
                
                // Final score: promedio ponderado
                $finalScore = ($similarityScore * 0.6) + ($mlScore * 0.4);

                // Solo crear matchings con score alto (> 0.5)
                if ($finalScore > 0.5) {
                    Matching::firstOrCreate(
                        [
                            'resume_id' => $analysis->resume_id,
                            'job_posting_id' => $analysis->job_posting_id,
                        ],
                        [
                            'similarity_score' => round($similarityScore, 4),
                            'ml_score' => round($mlScore, 4),
                            'final_score' => round($finalScore, 4),
                            'estado' => $this->getEstado($finalScore),
                            'filtros_aplicados' => [],
                            'features' => [
                                'skills_match' => $analysis->skills_match_score,
                                'experience_match' => $analysis->experience_score,
                                'education_match' => $analysis->education_score,
                            ],
                            'metadata' => [
                                'created_from_analysis' => true,
                                'analysis_id' => $analysis->id,
                            ],
                        ]
                    );
                }
            }

            $this->command->info('✅ Matchings creados exitosamente!');
        });
    }

    /**
     * Determinar el estado del matching basado en el score
     */
    private function getEstado(float $finalScore): string
    {
        if ($finalScore >= 0.8) {
            return 'pendiente'; // Candidato destacado, pendiente de revisión
        } elseif ($finalScore >= 0.65) {
            return 'pendiente'; // Candidato recomendado, pendiente de revisión
        } else {
            return 'pendiente';
        }
    }
}
