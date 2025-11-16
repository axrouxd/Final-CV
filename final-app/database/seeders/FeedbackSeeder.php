<?php

namespace Database\Seeders;

use App\Models\Feedback;
use App\Models\Matching;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FeedbackSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::transaction(function () {
            // Obtener matchings con score alto (pendientes de revisión)
            $matchings = Matching::where('final_score', '>=', 0.65)
                ->where('estado', 'pendiente')
                ->with(['jobPosting.user'])
                ->get();

            if ($matchings->isEmpty()) {
                $this->command->warn('⚠️ No se encontraron matchings. Ejecuta MatchingSeeder primero.');
                return;
            }

            // Obtener reclutadores
            $reclutadores = User::where('role', 'reclutador')->get();
            
            if ($reclutadores->isEmpty()) {
                $this->command->warn('⚠️ No se encontraron reclutadores.');
                return;
            }

            $resultados = ['contratado', 'rechazado', 'entrevistado', 'pendiente'];
            $comentarios = [
                'Candidato muy prometedor, experiencia sólida.',
                'Buen perfil, pero falta experiencia en algunas tecnologías específicas.',
                'Excelente candidato, proceso de entrevista en curso.',
                'CV interesante, pero no cumple todos los requisitos.',
                'Candidato destacado, altamente recomendado para la posición.',
                'Perfil adecuado, pero hay otros candidatos más calificados.',
            ];

            $count = 0;
            foreach ($matchings as $matching) {
                // Solo crear feedback para matchings de reclutadores existentes
                $reclutador = $matching->jobPosting->user;
                
                if (!$reclutador || $reclutador->role !== 'reclutador') {
                    continue;
                }

                // Crear feedback solo para algunos matchings (no todos)
                if (rand(1, 3) === 1) { // 33% de probabilidad
                    $resultado = $resultados[array_rand($resultados)];
                    $comentario = $comentarios[array_rand($comentarios)];

                    // Si el matching tiene score alto, tiene más probabilidad de ser contratado o entrevistado
                    if ($matching->final_score >= 0.8 && rand(1, 2) === 1) {
                        $resultado = rand(1, 2) === 1 ? 'contratado' : 'entrevistado';
                    }

                    Feedback::firstOrCreate(
                        [
                            'matching_id' => $matching->id,
                            'user_id' => $reclutador->id,
                        ],
                        [
                            'resultado' => $resultado,
                            'comentarios' => $comentario,
                            'procesado_para_reentrenamiento' => false,
                        ]
                    );
                    $count++;
                }
            }

            $this->command->info("✅ {$count} feedbacks creados exitosamente!");
        });
    }
}
