<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class JobPosting extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'department',
        'location',
        'employment_type',
        'required_skills',
        'preferred_skills',
        'min_experience_years',
        'education_level',
        'salary_min',
        'salary_max',
        'is_active',
        'closing_date',
        'status',
        'modalidad',
        'ciudad',
        'nivel',
        'soft_skills',
        'onet_code',
        'esco_code',
        'ml_metadata',
    ];

    protected $casts = [
        'required_skills' => 'array',
        'preferred_skills' => 'array',
        'soft_skills' => 'array',
        'ml_metadata' => 'array',
        'salary_min' => 'decimal:2',
        'salary_max' => 'decimal:2',
        'is_active' => 'boolean',
        'closing_date' => 'date',
    ];

    /**
     * Obtener el usuario que creó la oferta
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Obtener los análisis de CVs para esta oferta
     */
    public function resumeAnalyses(): HasMany
    {
        return $this->hasMany(ResumeAnalysis::class);
    }

    /**
     * Obtener el embedding de la oferta
     */
    public function embedding(): HasOne
    {
        return $this->hasOne(OfertaEmbedding::class);
    }

    /**
     * Obtener la empresa asociada a través del usuario
     */
    public function empresa()
    {
        return $this->user->empresa ?? null;
    }

    /**
     * Scope para ofertas activas
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('closing_date')
                    ->orWhere('closing_date', '>=', now());
            });
    }

    /**
     * Obtener los matchings de la oferta
     */
    public function matchings(): HasMany
    {
        return $this->hasMany(Matching::class);
    }

    /**
     * Obtener las solicitudes de empleo para esta oferta
     */
    public function applications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }
}

