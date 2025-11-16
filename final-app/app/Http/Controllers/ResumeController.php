<?php

namespace App\Http\Controllers;

use App\Events\CVProcesado;
use App\Jobs\ProcessResumeJob;
use App\Models\JobPosting;
use App\Models\Resume;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class ResumeController extends Controller
{
    /**
     * Mostrar página de CVs
     */
    public function index(Request $request): Response
    {
        $user = $request->user();
        
        // Si es ciudadano, solo ver sus propios CVs
        if ($user && $user->isCiudadano()) {
            $resumes = Resume::where('user_id', $user->id)
                ->with('analyses.jobPosting')
                ->latest()
                ->paginate(12);
        } else {
            // Admin/operador ven todos
            $resumes = Resume::with('analyses.jobPosting')
                ->latest()
                ->paginate(12);
        }

        $jobPostings = JobPosting::active()->get(['id', 'title']);

        return Inertia::render('resumes/index', [
            'resumes' => $resumes,
            'jobPostings' => $jobPostings,
        ]);
    }

    /**
     * Mostrar formulario de subida (para candidatos)
     */
    public function create(): Response
    {
        return Inertia::render('resumes/create');
    }

    /**
     * Subir y procesar CV
     */
    public function store(Request $request)
    {
        $user = $request->user();
        
        // Validar que el usuario sea ciudadano
        if (!$user || !$user->isCiudadano()) {
            return back()->withErrors(['error' => 'Solo los candidatos pueden subir CVs.']);
        }

        // Validaciones
        $validated = $request->validate([
            'file' => [
                'required',
                'file',
                'mimes:pdf,doc,docx,jpg,jpeg,png',
                'max:5120', // 5MB
            ],
        ], [
            'file.required' => 'Debes seleccionar un archivo.',
            'file.mimes' => 'El archivo debe ser PDF, DOCX, DOC, JPG o PNG.',
            'file.max' => 'El archivo no debe superar los 5MB.',
        ]);

        $file = $request->file('file');
        
        // Validación adicional de tamaño
        if ($file->getSize() > 5 * 1024 * 1024) {
            return back()->withErrors(['file' => 'El archivo excede el tamaño máximo de 5MB.']);
        }

        // TODO: Validación con ClamAV (si está configurado)
        // $this->scanWithClamAV($file);

        try {
            // Generar nombre único
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $userFolder = "cv/{$user->id}";
            $path = $file->storeAs($userFolder, $filename, 'local');

            // Obtener datos del candidato del usuario
            $ciudadano = $user->ciudadano;

            // Crear registro en BD
            $resume = Resume::create([
                'user_id' => $user->id,
                'candidate_name' => $ciudadano ? 
                    trim($ciudadano->nombres . ' ' . $ciudadano->apellidos) : 
                    $user->name,
                'candidate_email' => $user->email,
                'candidate_phone' => $ciudadano?->telefono,
                'original_filename' => $file->getClientOriginalName(),
                'stored_filename' => $filename,
                'file_path' => $path,
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
                'status' => 'procesando', // Estado inicial
            ]);

            // Dispatch Job con prioridad alta
            ProcessResumeJob::dispatch($resume)->onQueue('high');

            return redirect()->route('resumes.index')
                ->with('success', 'CV subido exitosamente. Se está procesando con IA...');
                
        } catch (\Exception $e) {
            return back()->withErrors([
                'error' => 'Error al subir el archivo: ' . $e->getMessage(),
            ]);
        }
    }

    /**
     * Escanear archivo con ClamAV (opcional)
     */
    private function scanWithClamAV($file): void
    {
        // TODO: Implementar escaneo con ClamAV si está disponible
        // Por ahora, solo logueamos
        \Log::info('ClamAV scan skipped - not configured', [
            'filename' => $file->getClientOriginalName(),
        ]);
    }
}

