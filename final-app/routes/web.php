<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return Inertia::render('welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        try {
            $user = auth()->user();
            $userId = $user->id;
            
            $stats = [
                'documents_count' => \App\Models\Document::where('user_id', $userId)->count() ?? 0,
                'resumes_count' => $user->isCiudadano() 
                    ? \App\Models\Resume::where('user_id', $userId)->count() 
                    : \App\Models\Resume::count() ?? 0,
                'job_postings_count' => $user->isCiudadano()
                    ? 0 // Ciudadanos no tienen ofertas propias
                    : \App\Models\JobPosting::where('user_id', $userId)->active()->count() ?? 0,
                'selected_resumes_count' => \App\Models\Resume::where('is_selected', true)->count() ?? 0,
            ];
            
            // Para ciudadanos, obtener ofertas sugeridas basadas en matchings
            $suggestedJobPostings = [];
            if ($user->isCiudadano()) {
                $suggestedJobPostings = \App\Models\Matching::whereHas('resume', function($query) use ($userId) {
                        $query->where('user_id', $userId);
                    })
                    ->with(['jobPosting.user.empresa', 'resume'])
                    ->where('final_score', '>=', 0.5) // Solo matchings con score >= 50%
                    ->whereHas('jobPosting', function($q) {
                        $q->where('is_active', true);
                    })
                    ->orderByDesc('final_score')
                    ->limit(6)
                    ->get()
                    ->map(function($matching) {
                        return [
                            'id' => $matching->jobPosting->id,
                            'title' => $matching->jobPosting->title,
                            'description' => $matching->jobPosting->description,
                            'location' => $matching->jobPosting->location,
                            'department' => $matching->jobPosting->department,
                            'employment_type' => $matching->jobPosting->employment_type,
                            'empresa' => $matching->jobPosting->user->empresa->nombre_comercial ?? 'Empresa',
                            'score' => round($matching->final_score * 100, 1),
                            'similarity_score' => round($matching->similarity_score * 100, 1),
                            'ml_score' => $matching->ml_score ? round($matching->ml_score * 100, 1) : null,
                            'matching_id' => $matching->id,
                            'estado' => $matching->estado,
                            'is_active' => $matching->jobPosting->is_active,
                        ];
                    })
                    ->values(); // Asegurar que sea un array indexado
            }
        } catch (\Exception $e) {
            // Log del error para debugging
            \Log::error('Error en dashboard: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'user_id' => auth()->id(),
            ]);
            
            // Si hay algún error, devolver valores por defecto
            $stats = [
                'documents_count' => 0,
                'resumes_count' => 0,
                'job_postings_count' => 0,
                'selected_resumes_count' => 0,
            ];
            $suggestedJobPostings = [];
        }
        
        return Inertia::render('dashboard', [
            'stats' => $stats,
            'suggestedJobPostings' => $suggestedJobPostings ?? [],
        ]);
    })->name('dashboard');

    // Gestión de Documentos
    Route::get('documents', [\App\Http\Controllers\DocumentController::class, 'index'])->name('documents.index');

    // Gestión de CVs
    Route::get('resumes', [\App\Http\Controllers\ResumeController::class, 'index'])->name('resumes.index');
    Route::get('resumes/create', [\App\Http\Controllers\ResumeController::class, 'create'])->name('resumes.create')->middleware('role:ciudadano');
    Route::post('resumes', [\App\Http\Controllers\ResumeController::class, 'store'])->name('resumes.store')->middleware('role:ciudadano');

    // Ofertas de Trabajo (no ciudadanos)
    Route::get('job-postings', [\App\Http\Controllers\JobPostingController::class, 'index'])->name('job-postings.index')->middleware('role:reclutador,admin,operador');
    Route::get('job-postings/create', [\App\Http\Controllers\JobPostingController::class, 'create'])->name('job-postings.create')->middleware('role:reclutador');
    Route::post('job-postings', [\App\Http\Controllers\JobPostingController::class, 'store'])->name('job-postings.store')->middleware('role:reclutador');
    Route::get('job-postings/{jobPosting}', [\App\Http\Controllers\JobPostingController::class, 'show'])->name('job-postings.show');
    Route::post('job-postings/{jobPosting}/close', [\App\Http\Controllers\JobPostingController::class, 'close'])->name('job-postings.close')->middleware('role:reclutador');
    
    // Candidatos (solo reclutadores)
    Route::get('job-postings/{jobPosting}/candidatos', [\App\Http\Controllers\CandidatoController::class, 'index'])->name('candidatos.index')->middleware('role:reclutador');
    Route::post('matchings/{matching}/contactar', [\App\Http\Controllers\CandidatoController::class, 'contactar'])->name('candidatos.contactar')->middleware('role:reclutador');
    
    // Feedback (solo reclutadores)
    Route::post('matchings/{matching}/feedback', [\App\Http\Controllers\FeedbackController::class, 'store'])->name('feedback.store')->middleware('role:reclutador');
    
    // Solicitudes de empleo (ciudadanos)
    Route::get('job-postings/{jobPosting}/apply', [\App\Http\Controllers\JobApplicationController::class, 'create'])->name('applications.create')->middleware('role:ciudadano');
    Route::post('job-postings/{jobPosting}/apply', [\App\Http\Controllers\JobApplicationController::class, 'store'])->name('applications.store')->middleware('role:ciudadano');
    Route::get('applications', [\App\Http\Controllers\JobApplicationController::class, 'index'])->name('applications.index')->middleware('role:ciudadano');
    Route::get('applications/{application}', [\App\Http\Controllers\JobApplicationController::class, 'show'])->name('applications.show');
});

// Verificación de email de empresa
Route::get('/empresa/verify/{id}', [\App\Http\Controllers\EmpresaVerificationController::class, 'verify'])
    ->name('empresa.verify');

require __DIR__.'/settings.php';
require __DIR__.'/channels.php';
