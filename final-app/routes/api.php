<?php

use App\Http\Controllers\Api\DocumentController;
use App\Http\Controllers\Api\JobPostingController;
use App\Http\Controllers\Api\ResumeController;
use Illuminate\Support\Facades\Route;
use Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful;

Route::middleware([EnsureFrontendRequestsAreStateful::class, 'auth:sanctum'])->group(function () {
    // Documentos
    Route::apiResource('documents', DocumentController::class);
    Route::get('documents/{document}/download', [DocumentController::class, 'download']);

    // Ofertas de trabajo
    Route::apiResource('job-postings', JobPostingController::class);
    Route::get('job-postings/{jobPosting}/top-candidates', [JobPostingController::class, 'topCandidates']);

    // CVs
    Route::apiResource('resumes', ResumeController::class);
    Route::post('resumes/{resume}/analyze', [ResumeController::class, 'analyze']);
    Route::post('resumes/{resume}/toggle-selection', [ResumeController::class, 'toggleSelection']);
    Route::get('resumes/{resume}/view', [ResumeController::class, 'view']);
    Route::get('resumes/{resume}/download', [ResumeController::class, 'download']);
});

