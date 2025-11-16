<?php

namespace App\Http\Controllers;

use App\Events\OfertaCerrada;
use App\Events\OfertaPublicada;
use App\Jobs\ProcesarOfertaMLJob;
use App\Models\Empresa;
use App\Models\JobPosting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class JobPostingController extends Controller
{
    /**
     * Mostrar página de ofertas de trabajo
     */
    public function index(Request $request): Response
    {
        $user = $request->user();
        
        // Si es ciudadano, no puede ver ofertas
        if ($user->isCiudadano()) {
            abort(403, 'No tienes permiso para ver ofertas de trabajo.');
        }
        
        // Reclutadores ven solo sus ofertas, admin/operador ven todas
        $query = JobPosting::query();
        if ($user->isReclutador()) {
            $query->where('user_id', $user->id);
        }
        
        $jobPostings = $query->withCount('resumeAnalyses')
            ->latest()
            ->paginate(12);

        return Inertia::render('job-postings/index', [
            'jobPostings' => $jobPostings,
        ]);
    }

    /**
     * Mostrar formulario de creación
     */
    public function create(): Response
    {
        return Inertia::render('job-postings/create');
    }

    /**
     * Crear nueva oferta de trabajo
     */
    public function store(Request $request)
    {
        $user = $request->user();
        
        // Verificar que el usuario sea reclutador
        if (!$user->isReclutador()) {
            return back()->withErrors(['error' => 'Solo los reclutadores pueden crear ofertas.']);
        }

        $empresa = $user->empresa;
        if (!$empresa) {
            return back()->withErrors(['error' => 'No se encontró información de tu empresa.']);
        }

        // Verificar cupo de ofertas
        if (!$empresa->tieneOfertasDisponibles()) {
            return back()->withErrors(['error' => 'Has alcanzado el límite de ofertas disponibles en tu plan.']);
        }

        $validated = $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
                Rule::unique('job_postings', 'title')->where(function ($query) use ($user) {
                    return $query->where('user_id', $user->id);
                }),
            ],
            'description' => ['required', 'string', 'min:50'],
            'required_skills' => ['required', 'array', 'min:3'],
            'required_skills.*' => ['required', 'string', 'max:100'],
            'preferred_skills' => ['nullable', 'array'],
            'preferred_skills.*' => ['nullable', 'string', 'max:100'],
            'min_experience_years' => ['nullable', 'integer', 'min:0', 'max:50'],
            'max_experience_years' => ['nullable', 'integer', 'min:0', 'max:50', 'gte:min_experience_years'],
            'employment_type' => ['required', 'string', Rule::in(['full-time', 'part-time', 'contract', 'temporary', 'internship'])],
            'modalidad' => ['required', 'string', Rule::in(['remoto', 'presencial', 'hibrido'])],
            'ciudad' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'salary_min' => ['nullable', 'numeric', 'min:0'],
            'salary_max' => ['nullable', 'numeric', 'min:0', 'gte:salary_min'],
            'closing_date' => ['required', 'date', 'after:today'],
            'department' => ['nullable', 'string', 'max:255'],
            'education_level' => ['nullable', 'string', 'max:255'],
        ], [
            'title.unique' => 'Ya tienes una oferta con este título. Elige otro título.',
            'required_skills.min' => 'Debes especificar al menos 3 habilidades técnicas.',
            'closing_date.after' => 'La fecha límite debe ser posterior a hoy.',
            'salary_max.gte' => 'El salario máximo debe ser mayor o igual al mínimo.',
        ]);

        return DB::transaction(function () use ($validated, $user, $empresa) {
            // Crear oferta con estado "publicada"
            $jobPosting = JobPosting::create([
                'user_id' => $user->id,
                'title' => $validated['title'],
                'description' => $validated['description'],
                'required_skills' => $validated['required_skills'],
                'preferred_skills' => $validated['preferred_skills'] ?? [],
                'min_experience_years' => $validated['min_experience_years'] ?? null,
                'employment_type' => $validated['employment_type'],
                'modalidad' => $validated['modalidad'],
                'ciudad' => $validated['ciudad'] ?? null,
                'location' => $validated['location'] ?? null,
                'salary_min' => $validated['salary_min'] ?? null,
                'salary_max' => $validated['salary_max'] ?? null,
                'closing_date' => $validated['closing_date'],
                'department' => $validated['department'] ?? null,
                'education_level' => $validated['education_level'] ?? null,
                'status' => 'publicada', // Cambiar de borrador a publicada
                'is_active' => true,
            ]);

            // Consumir una oferta disponible
            $empresa->consumirOferta();

            // Dispatch Job para procesamiento ML
            ProcesarOfertaMLJob::dispatch($jobPosting);

            // Disparar evento
            event(new OfertaPublicada($jobPosting));

            return redirect()->route('job-postings.index')
                ->with('success', 'Oferta publicada exitosamente. Se está procesando con IA...');
        });
    }

    /**
     * Mostrar detalle de oferta
     */
    public function show(Request $request, JobPosting $jobPosting): Response
    {
        $user = $request->user();
        
        // Si es ciudadano, verificar que tenga un matching con esta oferta
        $hasApplication = null;
        if ($user->isCiudadano()) {
            $hasMatching = \App\Models\Matching::whereHas('resume', function($query) use ($user) {
                    $query->where('user_id', $user->id);
                })
                ->where('job_posting_id', $jobPosting->id)
                ->where('final_score', '>=', 0.5)
                ->exists();
            
            if (!$hasMatching) {
                abort(403, 'No tienes permiso para ver esta oferta. Solo puedes ver ofertas sugeridas para ti.');
            }

            // Verificar si ya aplicó
            $hasApplication = \App\Models\JobApplication::where('user_id', $user->id)
                ->where('job_posting_id', $jobPosting->id)
                ->first();
        }
        
        $jobPosting->load([
            'resumeAnalyses' => function ($query) {
                $query->orderByDesc('overall_score');
            },
            'resumeAnalyses.resume',
            'embedding'
        ]);

        return Inertia::render('job-postings/show', [
            'jobPosting' => array_merge($jobPosting->toArray(), [
                'user_id' => $jobPosting->user_id,
            ]),
            'hasApplication' => $hasApplication ? [
                'id' => $hasApplication->id,
                'status' => $hasApplication->status,
            ] : null,
        ]);
    }

    /**
     * Cerrar una oferta de trabajo
     */
    public function close(Request $request, JobPosting $jobPosting)
    {
        $user = $request->user();
        
        // Verificar que el usuario sea el propietario de la oferta
        if ($jobPosting->user_id !== $user->id) {
            return back()->withErrors(['error' => 'No tienes permiso para cerrar esta oferta.']);
        }

        // Verificar que la oferta esté publicada
        if ($jobPosting->status !== 'publicada') {
            return back()->withErrors(['error' => 'Solo se pueden cerrar ofertas publicadas.']);
        }

        return DB::transaction(function () use ($jobPosting) {
            $jobPosting->update([
                'status' => 'cerrada',
                'is_active' => false,
            ]);

            // Disparar evento
            event(new OfertaCerrada($jobPosting));

            return back()->with('success', 'Oferta cerrada exitosamente.');
        });
    }
}
