<?php

namespace App\Http\Controllers;

use App\Events\CandidatoContactado;
use App\Models\Actividad;
use App\Models\JobPosting;
use App\Models\Matching;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class CandidatoController extends Controller
{
    /**
     * Listar candidatos de una oferta
     */
    public function index(Request $request, JobPosting $jobPosting): Response
    {
        $user = $request->user();
        
        // Verificar que el usuario sea dueño de la oferta o sea reclutador de la misma empresa
        if (!$user->isReclutador() || $jobPosting->user_id !== $user->id) {
            abort(403, 'No tienes permiso para ver los candidatos de esta oferta.');
        }

        // Filtros opcionales
        $minScore = $request->input('min_score', 0);
        $minExperiencia = $request->input('min_experiencia');
        $estado = $request->input('estado'); // 'pendiente', 'revisado', 'rechazado', 'aceptado'

        // Query con JOIN de matchings + resumes + users
        $query = Matching::where('job_posting_id', $jobPosting->id)
            ->with(['resume.user', 'resume.embedding', 'feedback'])
            ->orderByDesc('final_score');

        // Aplicar filtros
        if ($minScore > 0) {
            $query->where('final_score', '>=', $minScore / 100); // Convertir porcentaje a decimal
        }

        if ($estado) {
            $query->where('estado', $estado);
        }

        $matchings = $query->paginate(20);

        // Transformar datos para el frontend
        $candidatos = $matchings->map(function ($matching) use ($jobPosting) {
            $resume = $matching->resume;
            $skillsCV = array_map('strtolower', $resume->skills ?? []);
            $skillsRequeridas = array_map('strtolower', $jobPosting->required_skills ?? []);
            
            // Calcular habilidades coincidentes y faltantes
            $skillsCoincidentes = array_intersect($skillsCV, $skillsRequeridas);
            $skillsFaltantes = array_diff($skillsRequeridas, $skillsCV);

            // Calcular años de experiencia
            $anosExperiencia = 0;
            if ($resume->experiencia_laboral) {
                foreach ($resume->experiencia_laboral as $exp) {
                    $inicio = $exp['fecha_inicio'] ?? null;
                    $fin = $exp['fecha_fin'] ?? 'actual';
                    
                    if ($inicio) {
                        try {
                            $inicioDate = \Carbon\Carbon::parse($inicio);
                            $finDate = $fin === 'actual' ? now() : \Carbon\Carbon::parse($fin);
                            $anosExperiencia += $inicioDate->diffInYears($finDate);
                        } catch (\Exception $e) {
                            // Ignorar errores de parsing
                        }
                    }
                }
            }

            return [
                'id' => $matching->id,
                'matching_id' => $matching->id,
                'resume_id' => $resume->id,
                'candidate_name' => $resume->candidate_name,
                'candidate_email' => $resume->candidate_email,
                'candidate_phone' => $resume->candidate_phone,
                'foto' => null, // Por ahora null, se puede agregar si hay foto
                'score' => round($matching->final_score * 100, 1),
                'similarity_score' => round($matching->similarity_score * 100, 1),
                'ml_score' => $matching->ml_score ? round($matching->ml_score * 100, 1) : null,
                'estado' => $matching->estado,
                'anos_experiencia' => $anosExperiencia,
                'skills_coincidentes' => array_values($skillsCoincidentes),
                'skills_faltantes' => array_values($skillsFaltantes),
                'skills_cv' => $resume->skills ?? [],
                'summary' => $resume->summary,
                'experiencia_laboral' => $resume->experiencia_laboral ?? [],
                'education' => $resume->education ?? [],
                'created_at' => $matching->created_at->toDateTimeString(),
                'contactado' => $matching->estado === 'contactado' || in_array($matching->estado, ['revisado', 'aceptado']),
                'feedback' => $matching->feedback ? [
                    'resultado' => $matching->feedback->resultado,
                    'comentarios' => $matching->feedback->comentarios,
                ] : null,
            ];
        });

        return Inertia::render('job-postings/candidatos', [
            'jobPosting' => $jobPosting->only(['id', 'title', 'description', 'required_skills', 'preferred_skills']),
            'candidatos' => $candidatos,
            'pagination' => [
                'current_page' => $matchings->currentPage(),
                'last_page' => $matchings->lastPage(),
                'per_page' => $matchings->perPage(),
                'total' => $matchings->total(),
            ],
            'filters' => [
                'min_score' => $minScore,
                'min_experiencia' => $minExperiencia,
                'estado' => $estado,
            ],
        ]);
    }

    /**
     * Contactar candidato
     */
    public function contactar(Request $request, Matching $matching)
    {
        $user = $request->user();
        
        // Verificar permisos
        if (!$user->isReclutador() || $matching->jobPosting->user_id !== $user->id) {
            return back()->withErrors(['error' => 'No tienes permiso para contactar a este candidato.']);
        }

        // Validar que el candidato no haya sido contactado antes
        if (in_array($matching->estado, ['contactado', 'revisado', 'aceptado'])) {
            return back()->withErrors(['error' => 'Este candidato ya ha sido contactado anteriormente.']);
        }

        // Validaciones
        $validated = $request->validate([
            'mensaje_personalizado' => ['nullable', 'string', 'max:1000'],
        ]);

        return DB::transaction(function () use ($matching, $user, $validated) {
            // Cambiar estado del matching
            $matching->update(['estado' => 'contactado']);

            // Registrar actividad
            Actividad::create([
                'matching_id' => $matching->id,
                'user_id' => $user->id,
                'tipo' => 'contactado',
                'descripcion' => 'Candidato contactado por la empresa',
                'metadata' => [
                    'mensaje_personalizado' => $validated['mensaje_personalizado'] ?? null,
                    'job_title' => $matching->jobPosting->title,
                    'candidate_name' => $matching->resume->candidate_name,
                ],
            ]);

            // Disparar evento
            event(new CandidatoContactado($matching, $user, $validated['mensaje_personalizado'] ?? null));

            return back()->with('success', 'Candidato contactado exitosamente. Se enviará una notificación por email.');
        });
    }
}
