<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Matching extends Model
{
    use HasFactory;

    protected $fillable = [
        'resume_id',
        'job_posting_id',
        'similarity_score',
        'ml_score',
        'final_score',
        'estado',
        'filtros_aplicados',
        'features',
        'metadata',
    ];

    protected $casts = [
        'similarity_score' => 'decimal:4',
        'ml_score' => 'decimal:4',
        'final_score' => 'decimal:4',
        'filtros_aplicados' => 'array',
        'features' => 'array',
        'metadata' => 'array',
    ];

    /**
     * Obtener el CV asociado
     */
    public function resume(): BelongsTo
    {
        return $this->belongsTo(Resume::class);
    }

    /**
     * Obtener la oferta asociada
     */
    public function jobPosting(): BelongsTo
    {
        return $this->belongsTo(JobPosting::class);
    }

    /**
     * Scope para matchings pendientes
     */
    public function scopePendientes($query)
    {
        return $query->where('estado', 'pendiente');
    }

    /**
     * Scope para matchings con score alto
     */
    public function scopeHighScore($query, float $threshold = 0.75)
    {
        return $query->where('final_score', '>=', $threshold);
    }

    /**
     * Scope para ordenar por score
     */
    public function scopeOrderedByScore($query)
    {
        return $query->orderByDesc('final_score');
    }

    /**
     * Obtener el feedback asociado
     */
    public function feedback(): HasOne
    {
        return $this->hasOne(\App\Models\Feedback::class);
    }
}
