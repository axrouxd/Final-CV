<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\JobPosting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class JobPostingController extends Controller
{
    /**
     * Listar ofertas de trabajo
     */
    public function index(Request $request): JsonResponse
    {
        $query = JobPosting::query();

        if ($request->has('active')) {
            $query->active();
        }

        if ($request->user()) {
            $query->where('user_id', $request->user()->id);
        }

        $jobPostings = $query->latest()->paginate(20);

        return response()->json($jobPostings);
    }

    /**
     * Crear una nueva oferta de trabajo
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'department' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'employment_type' => 'nullable|string|in:full-time,part-time,contract',
            'required_skills' => 'required|array',
            'required_skills.*' => 'string',
            'preferred_skills' => 'nullable|array',
            'preferred_skills.*' => 'string',
            'min_experience_years' => 'nullable|integer|min:0',
            'education_level' => 'nullable|string',
            'salary_min' => 'nullable|numeric|min:0',
            'salary_max' => 'nullable|numeric|min:0|gte:salary_min',
            'closing_date' => 'nullable|date|after:today',
        ]);

        $jobPosting = JobPosting::create([
            ...$validated,
            'user_id' => $request->user()->id,
        ]);

        return response()->json($jobPosting, 201);
    }

    /**
     * Mostrar una oferta específica
     */
    public function show(JobPosting $jobPosting): JsonResponse
    {
        $jobPosting->load('resumeAnalyses.resume');

        return response()->json($jobPosting);
    }

    /**
     * Actualizar una oferta
     */
    public function update(Request $request, JobPosting $jobPosting): JsonResponse
    {
        if ($jobPosting->user_id !== $request->user()->id) {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'department' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'employment_type' => 'nullable|string|in:full-time,part-time,contract',
            'required_skills' => 'sometimes|required|array',
            'required_skills.*' => 'string',
            'preferred_skills' => 'nullable|array',
            'preferred_skills.*' => 'string',
            'min_experience_years' => 'nullable|integer|min:0',
            'education_level' => 'nullable|string',
            'salary_min' => 'nullable|numeric|min:0',
            'salary_max' => 'nullable|numeric|min:0',
            'is_active' => 'sometimes|boolean',
            'closing_date' => 'nullable|date',
        ]);

        $jobPosting->update($validated);

        return response()->json($jobPosting);
    }

    /**
     * Eliminar una oferta
     */
    public function destroy(Request $request, JobPosting $jobPosting): JsonResponse
    {
        if ($jobPosting->user_id !== $request->user()->id) {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        $jobPosting->delete();

        return response()->json(['message' => 'Oferta eliminada']);
    }

    /**
     * Obtener mejores candidatos para una oferta
     */
    public function topCandidates(JobPosting $jobPosting): JsonResponse
    {
        $topCandidates = $jobPosting->resumeAnalyses()
            ->completed()
            ->orderedByScore()
            ->with('resume')
            ->limit(10)
            ->get();

        return response()->json($topCandidates);
    }
}

