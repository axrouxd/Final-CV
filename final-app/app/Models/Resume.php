<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Resume extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'candidate_name',
        'candidate_email',
        'candidate_phone',
        'original_filename',
        'stored_filename',
        'file_path',
        'mime_type',
        'file_size',
        'extracted_data',
        'skills',
        'experience',
        'education',
        'summary',
        'ml_score',
        'is_processed',
        'is_selected',
        'status',
        'experiencia_laboral',
        'idiomas',
        'contacto',
        'error_message',
    ];

    protected $casts = [
        'extracted_data' => 'array',
        'skills' => 'array',
        'experience' => 'array',
        'education' => 'array',
        'experiencia_laboral' => 'array',
        'idiomas' => 'array',
        'contacto' => 'array',
        'ml_score' => 'decimal:2',
        'is_processed' => 'boolean',
        'is_selected' => 'boolean',
        'file_size' => 'integer',
    ];

    /**
     * Obtener el usuario asociado (si existe)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Obtener los análisis del CV
     */
    public function analyses(): HasMany
    {
        return $this->hasMany(ResumeAnalysis::class);
    }

    /**
     * Scope para CVs procesados
     */
    public function scopeProcessed($query)
    {
        return $query->where('is_processed', true);
    }

    /**
     * Scope para CVs seleccionados
     */
    public function scopeSelected($query)
    {
        return $query->where('is_selected', true);
    }

    /**
     * Scope para ordenar por score ML
     */
    public function scopeOrderedByScore($query)
    {
        return $query->orderByDesc('ml_score');
    }

    /**
     * Obtener el embedding del CV
     */
    public function embedding(): HasOne
    {
        return $this->hasOne(CvEmbedding::class);
    }

    /**
     * Obtener las solicitudes de empleo que usan este CV
     */
    public function applications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }

    /**
     * Verificar si el CV está procesado
     */
    public function isProcesado(): bool
    {
        return $this->status === 'procesado';
    }

    /**
     * Verificar si el CV está procesando
     */
    public function isProcesando(): bool
    {
        return $this->status === 'procesando';
    }

    /**
     * Obtener los matchings del CV
     */
    public function matchings(): HasMany
    {
        return $this->hasMany(Matching::class);
    }
}

