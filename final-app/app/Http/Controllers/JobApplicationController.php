<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use App\Models\JobPosting;
use App\Models\Resume;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class JobApplicationController extends Controller
{
    /**
     * Mostrar formulario para aplicar a una oferta
     */
    public function create(JobPosting $jobPosting): Response
    {
        $user = auth()->user();
        
        // Verificar que el usuario sea ciudadano
        if (!$user->isCiudadano()) {
            abort(403, 'Solo los ciudadanos pueden aplicar a ofertas.');
        }

        // Verificar que tenga un matching con esta oferta
        $hasMatching = \App\Models\Matching::whereHas('resume', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->where('job_posting_id', $jobPosting->id)
            ->where('final_score', '>=', 0.5)
            ->exists();
        
        if (!$hasMatching) {
            return redirect()->route('job-postings.show', $jobPosting->id)
                ->with('error', 'Esta oferta no está disponible para ti. Solo puedes aplicar a ofertas sugeridas.');
        }

        // Verificar que no haya aplicado ya
        $existingApplication = JobApplication::where('user_id', $user->id)
            ->where('job_posting_id', $jobPosting->id)
            ->first();

        if ($existingApplication) {
            return redirect()->route('applications.show', $existingApplication->id)
                ->with('info', 'Ya has aplicado a esta oferta.');
        }

        // Obtener CVs del usuario
        $resumes = Resume::where('user_id', $user->id)
            ->where('is_processed', true)
            ->get();

        return Inertia::render('job-applications/create', [
            'jobPosting' => $jobPosting,
            'resumes' => $resumes,
        ]);
    }

    /**
     * Guardar solicitud de empleo
     */
    public function store(Request $request, JobPosting $jobPosting)
    {
        $user = $request->user();
        
        // Verificar que el usuario sea ciudadano
        if (!$user->isCiudadano()) {
            return back()->withErrors(['error' => 'Solo los ciudadanos pueden aplicar a ofertas.']);
        }

        // Verificar que no haya aplicado ya
        $existingApplication = JobApplication::where('user_id', $user->id)
            ->where('job_posting_id', $jobPosting->id)
            ->first();

        if ($existingApplication) {
            return redirect()->route('applications.show', $existingApplication->id)
                ->with('info', 'Ya has aplicado a esta oferta.');
        }

        // Verificar que la oferta esté activa
        if (!$jobPosting->is_active || $jobPosting->status !== 'publicada') {
            return back()->withErrors(['error' => 'Esta oferta ya no está disponible.']);
        }

        $validated = $request->validate([
            'resume_id' => 'required|exists:resumes,id',
            'cover_letter' => 'nullable|string|max:2000',
        ], [
            'resume_id.required' => 'Debes seleccionar un CV para aplicar.',
            'resume_id.exists' => 'El CV seleccionado no existe.',
            'cover_letter.max' => 'La carta de presentación no puede exceder 2000 caracteres.',
        ]);

        // Verificar que el CV pertenezca al usuario
        $resume = Resume::where('id', $validated['resume_id'])
            ->where('user_id', $user->id)
            ->first();

        if (!$resume) {
            return back()->withErrors(['error' => 'El CV seleccionado no te pertenece.']);
        }

        return DB::transaction(function () use ($validated, $user, $jobPosting, $resume) {
            $application = JobApplication::create([
                'user_id' => $user->id,
                'job_posting_id' => $jobPosting->id,
                'resume_id' => $resume->id,
                'cover_letter' => $validated['cover_letter'] ?? null,
                'status' => 'pendiente',
            ]);

            return redirect()->route('applications.show', $application->id)
                ->with('success', '¡Solicitud enviada exitosamente!');
        });
    }

    /**
     * Mostrar estado de una solicitud
     */
    public function show(JobApplication $application): Response
    {
        $user = auth()->user();
        
        // Verificar que el usuario sea el dueño de la solicitud o un reclutador
        if ($application->user_id !== $user->id && !$user->isReclutador()) {
            abort(403, 'No tienes permiso para ver esta solicitud.');
        }

        $application->load(['jobPosting.user.empresa', 'resume']);

        return Inertia::render('job-applications/show', [
            'application' => $application,
        ]);
    }

    /**
     * Listar solicitudes del usuario (ciudadano)
     */
    public function index(Request $request): Response
    {
        $user = $request->user();
        
        // Verificar que el usuario sea ciudadano
        if (!$user->isCiudadano()) {
            abort(403, 'Solo los ciudadanos pueden ver sus solicitudes.');
        }

        $applications = JobApplication::where('user_id', $user->id)
            ->with(['jobPosting.user.empresa', 'resume'])
            ->latest()
            ->paginate(10);

        return Inertia::render('job-applications/index', [
            'applications' => $applications,
        ]);
    }
}
