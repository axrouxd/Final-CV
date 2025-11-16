<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResumeAnalysis extends Model
{
    use HasFactory;

    protected $fillable = [
        'resume_id',
        'job_posting_id',
        'overall_score',
        'skills_match_score',
        'experience_score',
        'education_score',
        'skill_matches',
        'missing_skills',
        'strengths',
        'weaknesses',
        'recommendation',
        'processing_status',
        'error_message',
    ];

    protected $casts = [
        'overall_score' => 'decimal:2',
        'skills_match_score' => 'decimal:2',
        'experience_score' => 'decimal:2',
        'education_score' => 'decimal:2',
        'skill_matches' => 'array',
        'missing_skills' => 'array',
        'strengths' => 'array',
        'weaknesses' => 'array',
    ];

    /**
     * Obtener el CV analizado
     */
    public function resume(): BelongsTo
    {
        return $this->belongsTo(Resume::class);
    }

    /**
     * Obtener la oferta de trabajo relacionada
     */
    public function jobPosting(): BelongsTo
    {
        return $this->belongsTo(JobPosting::class);
    }

    /**
     * Scope para análisis completados
     */
    public function scopeCompleted($query)
    {
        return $query->where('processing_status', 'completed');
    }

    /**
     * Scope para ordenar por score
     */
    public function scopeOrderedByScore($query)
    {
        return $query->orderByDesc('overall_score');
    }
}

