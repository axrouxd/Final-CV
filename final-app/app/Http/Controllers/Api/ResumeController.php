<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\AnalyzeResumeJob;
use App\Jobs\ProcessResumeJob;
use App\Models\JobPosting;
use App\Models\Resume;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ResumeController extends Controller
{

    /**
     * Listar CVs
     */
    public function index(Request $request): JsonResponse
    {
        $query = Resume::query();

        if ($request->has('job_posting_id')) {
            $query->whereHas('analyses', function ($q) use ($request) {
                $q->where('job_posting_id', $request->job_posting_id);
            });
        }

        if ($request->has('is_selected')) {
            $query->where('is_selected', $request->boolean('is_selected'));
        }

        if ($request->has('min_score')) {
            $query->where('ml_score', '>=', $request->min_score);
        }

        $resumes = $query->latest()->paginate(20);

        return response()->json($resumes);
    }

    /**
     * Subir un nuevo CV
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'file' => 'required|file|mimes:pdf,doc,docx|max:5120', // 5MB máximo
            'candidate_name' => 'required|string|max:255',
            'candidate_email' => 'required|email|max:255',
            'candidate_phone' => 'nullable|string|max:20',
            'job_posting_id' => 'nullable|exists:job_postings,id',
        ]);

        $file = $request->file('file');
        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('resumes', $filename, 'local');

        $resume = Resume::create([
            'candidate_name' => $validated['candidate_name'],
            'candidate_email' => $validated['candidate_email'],
            'candidate_phone' => $validated['candidate_phone'] ?? null,
            'original_filename' => $file->getClientOriginalName(),
            'stored_filename' => $filename,
            'file_path' => $path,
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
        ]);

        // Procesar CV con ML
        $jobPosting = $validated['job_posting_id'] 
            ? JobPosting::find($validated['job_posting_id'])
            : null;

        ProcessResumeJob::dispatch($resume, $jobPosting);

        return response()->json($resume, 201);
    }

    /**
     * Mostrar un CV específico
     */
    public function show(Resume $resume): JsonResponse
    {
        $resume->load('analyses.jobPosting');

        return response()->json($resume);
    }

    /**
     * Analizar CV contra una oferta de trabajo
     */
    public function analyze(Request $request, Resume $resume): JsonResponse
    {
        $validated = $request->validate([
            'job_posting_id' => 'required|exists:job_postings,id',
        ]);

        $jobPosting = JobPosting::findOrFail($validated['job_posting_id']);

        // Procesar análisis
        AnalyzeResumeJob::dispatch($resume, $jobPosting);

        return response()->json([
            'message' => 'Análisis iniciado',
            'resume_id' => $resume->id,
            'job_posting_id' => $jobPosting->id,
        ]);
    }

    /**
     * Marcar/desmarcar CV como seleccionado
     */
    public function toggleSelection(Request $request, Resume $resume): JsonResponse
    {
        $resume->update([
            'is_selected' => !$resume->is_selected,
        ]);

        return response()->json($resume);
    }

    /**
     * Visualizar un CV en el navegador
     */
    public function view(Resume $resume)
    {
        if (!Storage::disk('local')->exists($resume->file_path)) {
            return response()->json(['message' => 'Archivo no encontrado'], 404);
        }

        $filePath = Storage::disk('local')->path($resume->file_path);
        $mimeType = $resume->mime_type ?: Storage::disk('local')->mimeType($resume->file_path);

        // Para PDFs, mostrarlos en el navegador
        if ($mimeType === 'application/pdf') {
            return response()->file($filePath, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . $resume->original_filename . '"',
            ]);
        }

        // Para otros tipos de archivo (doc, docx), forzar descarga
        return Storage::disk('local')->download(
            $resume->file_path,
            $resume->original_filename
        );
    }

    /**
     * Descargar un CV
     */
    public function download(Resume $resume)
    {
        if (!Storage::disk('local')->exists($resume->file_path)) {
            return response()->json(['message' => 'Archivo no encontrado'], 404);
        }

        return Storage::disk('local')->download(
            $resume->file_path,
            $resume->original_filename
        );
    }

    /**
     * Eliminar un CV
     */
    public function destroy(Resume $resume): JsonResponse
    {
        Storage::disk('local')->delete($resume->file_path);
        $resume->delete();

        return response()->json(['message' => 'CV eliminado']);
    }
}

