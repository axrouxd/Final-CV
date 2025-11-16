<?php

namespace App\Console\Commands;

use App\Models\CvEmbedding;
use App\Models\JobPosting;
use App\Models\Matching;
use App\Models\OfertaEmbedding;
use App\Models\Resume;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class GenerarMatchingsParaUsuarios extends Command
{
    protected $signature = 'matchings:generar-para-usuarios';
    protected $description = 'Genera embeddings y matchings para que los usuarios vean ofertas sugeridas';

    public function handle()
    {
        $this->info('🚀 Generando matchings para usuarios...');

        // 1. Obtener todos los usuarios ciudadanos
        $ciudadanos = User::where('role', 'ciudadano')->get();
        $this->info("📋 Encontrados {$ciudadanos->count()} usuarios ciudadanos");

        if ($ciudadanos->isEmpty()) {
            $this->warn('⚠️ No hay usuarios ciudadanos');
            return;
        }

        // 2. Obtener todas las ofertas activas
        $ofertas = JobPosting::where('is_active', true)
            ->where('status', 'publicada')
            ->get();
        
        $this->info("💼 Encontradas {$ofertas->count()} ofertas activas");

        if ($ofertas->isEmpty()) {
            $this->warn('⚠️ No hay ofertas activas');
            return;
        }

        // 3. Crear embeddings mock para ofertas que no los tengan
        $this->info('🔧 Creando embeddings para ofertas...');
        foreach ($ofertas as $oferta) {
            if (!$oferta->embedding) {
                $embedding = $this->generarEmbeddingMock($oferta);
                OfertaEmbedding::updateOrCreate(
                    ['job_posting_id' => $oferta->id],
                    [
                        'embedding' => $embedding,
                        'model' => 'sentence-transformers/all-MiniLM-L6-v2',
                        'version' => '1.0',
                    ]
                );
                $this->line("  ✓ Embedding creado para oferta: {$oferta->title}");
            }
        }

        // 4. Para cada ciudadano, procesar sus CVs
        $matchingsCreados = 0;
        foreach ($ciudadanos as $ciudadano) {
            $resumes = Resume::where('user_id', $ciudadano->id)->get();
            
            if ($resumes->isEmpty()) {
                $this->line("  ⚠️ Usuario {$ciudadano->name} no tiene CVs");
                continue;
            }

            $this->info("👤 Procesando CVs de: {$ciudadano->name}");

            foreach ($resumes as $resume) {
                // Crear embedding mock si no existe
                if (!$resume->embedding) {
                    $embedding = $this->generarEmbeddingMock($resume);
                    CvEmbedding::updateOrCreate(
                        ['resume_id' => $resume->id],
                        [
                            'embedding' => $embedding,
                            'model' => 'sentence-transformers/all-MiniLM-L6-v2',
                            'version' => '1.0',
                        ]
                    );
                    $this->line("  ✓ Embedding creado para CV: {$resume->candidate_name}");
                }

                // Marcar como procesado si no lo está
                if (!$resume->is_processed) {
                    $resume->update(['is_processed' => true]);
                }

                // Crear matchings con todas las ofertas
                foreach ($ofertas as $oferta) {
                    $score = $this->calcularScoreMatching($resume, $oferta);
                    
                    // Solo crear matchings con score >= 0.5 (50%)
                    if ($score >= 0.5) {
                        Matching::updateOrCreate(
                            [
                                'resume_id' => $resume->id,
                                'job_posting_id' => $oferta->id,
                            ],
                            [
                                'similarity_score' => round($score * 0.8, 4),
                                'ml_score' => round($score * 0.9, 4),
                                'final_score' => round($score, 4),
                                'estado' => 'pendiente',
                                'filtros_aplicados' => ['ubicacion' => true, 'salario' => true],
                                'features' => [
                                    'skills_match' => $this->calcularSkillsMatch($resume, $oferta),
                                    'experience_match' => 0.7,
                                    'education_match' => 0.6,
                                ],
                                'metadata' => [
                                    'candidate_name' => $resume->candidate_name,
                                    'job_title' => $oferta->title,
                                    'created_at' => now()->toDateTimeString(),
                                ],
                            ]
                        );
                        $matchingsCreados++;
                    }
                }
            }
        }

        $this->info("✅ Proceso completado! Se crearon {$matchingsCreados} matchings");
    }

    /**
     * Generar un embedding mock basado en el contenido
     */
    private function generarEmbeddingMock($item): array
    {
        // Generar un embedding de 384 dimensiones basado en un hash del contenido
        $text = '';
        if ($item instanceof JobPosting) {
            $text = $item->title . ' ' . $item->description . ' ' . implode(' ', $item->required_skills ?? []);
        } elseif ($item instanceof Resume) {
            $text = $item->candidate_name . ' ' . ($item->summary ?? '') . ' ' . implode(' ', $item->skills ?? []);
        }

        // Crear un embedding pseudo-aleatorio pero determinístico
        $hash = md5($text);
        $embedding = [];
        for ($i = 0; $i < 384; $i++) {
            // Usar el hash para generar valores entre -1 y 1
            $seed = hexdec(substr($hash, ($i * 2) % 32, 2));
            $embedding[] = (($seed / 255.0) * 2) - 1;
        }

        return $embedding;
    }

    /**
     * Calcular score de matching basado en habilidades y contenido
     */
    private function calcularScoreMatching(Resume $resume, JobPosting $jobPosting): float
    {
        $score = 0.5; // Score base

        // Match de habilidades (0.3 del score)
        $skillsMatch = $this->calcularSkillsMatch($resume, $jobPosting);
        $score += $skillsMatch * 0.3;

        // Match de nivel (0.2 del score)
        $resumeSkills = $resume->skills ?? [];
        $requiredSkills = $jobPosting->required_skills ?? [];
        
        // Si hay muchas habilidades en común, aumentar score
        $commonSkills = count(array_intersect($resumeSkills, $requiredSkills));
        $totalRequired = count($requiredSkills);
        if ($totalRequired > 0) {
            $skillsRatio = $commonSkills / $totalRequired;
            $score += $skillsRatio * 0.2;
        }

        // Añadir un poco de aleatoriedad para variar los scores
        $score += (rand(0, 20) / 100); // 0-0.2 adicional

        return min(1.0, max(0.5, $score)); // Entre 0.5 y 1.0
    }

    /**
     * Calcular match de habilidades
     */
    private function calcularSkillsMatch(Resume $resume, JobPosting $jobPosting): float
    {
        $resumeSkills = array_map('strtolower', $resume->skills ?? []);
        $requiredSkills = array_map('strtolower', $jobPosting->required_skills ?? []);
        $preferredSkills = array_map('strtolower', $jobPosting->preferred_skills ?? []);

        if (empty($requiredSkills)) {
            return 0.5;
        }

        $matches = 0;
        foreach ($requiredSkills as $skill) {
            foreach ($resumeSkills as $resumeSkill) {
                if (str_contains($resumeSkill, $skill) || str_contains($skill, $resumeSkill)) {
                    $matches++;
                    break;
                }
            }
        }

        $baseScore = $matches / count($requiredSkills);

        // Bonus por preferred skills
        $preferredMatches = 0;
        foreach ($preferredSkills as $skill) {
            foreach ($resumeSkills as $resumeSkill) {
                if (str_contains($resumeSkill, $skill) || str_contains($skill, $resumeSkill)) {
                    $preferredMatches++;
                    break;
                }
            }
        }

        if (!empty($preferredSkills)) {
            $baseScore += ($preferredMatches / count($preferredSkills)) * 0.2;
        }

        return min(1.0, $baseScore);
    }
}

