<?php

namespace Database\Seeders;

use App\Models\JobPosting;
use App\Models\Resume;
use App\Models\ResumeAnalysis;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ResumeAnalysisSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::transaction(function () {
            $resumes = Resume::where('is_processed', true)->get();
            $jobPostings = JobPosting::where('is_active', true)->get();

            if ($resumes->isEmpty() || $jobPostings->isEmpty()) {
                $this->command->warn('⚠️ No se encontraron CVs procesados u ofertas activas. Ejecuta ResumeSeeder y JobPostingSeeder primero.');
                return;
            }

            // Análisis para cada combinación de CV y Oferta
            foreach ($resumes as $resume) {
                foreach ($jobPostings as $jobPosting) {
                    // Calcular scores basados en habilidades coincidentes
                    $resumeSkills = $resume->skills ?? [];
                    $requiredSkills = $jobPosting->required_skills ?? [];
                    $preferredSkills = $jobPosting->preferred_skills ?? [];

                    $matchedSkills = array_intersect($resumeSkills, $requiredSkills);
                    $preferredMatched = array_intersect($resumeSkills, $preferredSkills);
                    $missingSkills = array_diff($requiredSkills, $resumeSkills);

                    $skillsMatchCount = count($matchedSkills);
                    $requiredSkillsCount = count($requiredSkills);
                    $skillsMatchScore = $requiredSkillsCount > 0 
                        ? min(1.0, ($skillsMatchCount + count($preferredMatched) * 0.5) / $requiredSkillsCount)
                        : 0.5;

                    // Calcular experiencia score basado en años de experiencia
                    $experienceYears = $this->calculateExperienceYears($resume);
                    $requiredYears = $jobPosting->min_experience_years ?? 0;
                    $experienceScore = $requiredYears > 0 
                        ? min(1.0, $experienceYears / max($requiredYears, $experienceYears))
                        : 0.7;

                    // Education score (simulado)
                    $educationScore = 0.8;

                    // Overall score (promedio ponderado)
                    $overallScore = ($skillsMatchScore * 0.5) + ($experienceScore * 0.3) + ($educationScore * 0.2);

                    // Solo crear análisis si el score es razonable (> 0.4)
                    if ($overallScore > 0.4) {
                        ResumeAnalysis::firstOrCreate(
                            [
                                'resume_id' => $resume->id,
                                'job_posting_id' => $jobPosting->id,
                            ],
                            [
                                'overall_score' => round($overallScore * 100, 2),
                                'skills_match_score' => round($skillsMatchScore * 100, 2),
                                'experience_score' => round($experienceScore * 100, 2),
                                'education_score' => round($educationScore * 100, 2),
                                'skill_matches' => array_values($matchedSkills),
                                'missing_skills' => array_values($missingSkills),
                                'strengths' => [
                                    'Experiencia relevante',
                                    'Habilidades técnicas sólidas',
                                    count($preferredMatched) > 0 ? 'Habilidades adicionales valoradas' : null,
                                ],
                                'weaknesses' => count($missingSkills) > 0 
                                    ? ['Faltan algunas habilidades requeridas: ' . implode(', ', array_slice($missingSkills, 0, 3))]
                                    : [],
                                'recommendation' => $this->getRecommendation($overallScore),
                                'processing_status' => 'completed',
                            ]
                        );
                    }
                }
            }

            $this->command->info('✅ Análisis de CVs creados exitosamente!');
        });
    }

    /**
     * Calcular años de experiencia del CV
     */
    private function calculateExperienceYears(Resume $resume): int
    {
        $experience = $resume->experience ?? [];
        $totalMonths = 0;

        foreach ($experience as $exp) {
            $startDate = isset($exp['start_date']) ? new \DateTime($exp['start_date']) : null;
            $endDate = isset($exp['end_date']) && $exp['end_date'] 
                ? new \DateTime($exp['end_date']) 
                : new \DateTime(); // Si no hay end_date, asumir presente

            if ($startDate) {
                $diff = $startDate->diff($endDate);
                $totalMonths += ($diff->y * 12) + $diff->m;
            }
        }

        return (int) ($totalMonths / 12);
    }

    /**
     * Obtener recomendación basada en el score
     */
    private function getRecommendation(float $score): string
    {
        if ($score >= 0.8) {
            return 'Candidato altamente recomendado. Excelente match con los requisitos.';
        } elseif ($score >= 0.6) {
            return 'Candidato recomendado. Buen perfil para la posición.';
        } elseif ($score >= 0.4) {
            return 'Candidato a considerar. Puede requerir capacitación adicional.';
        } else {
            return 'Candidato no recomendado. No cumple con los requisitos mínimos.';
        }
    }
}
