<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentAnalysis extends Model
{
    use HasFactory;

    protected $fillable = [
        'document_id',
        'analysis_type',
        'extracted_text',
        'document_category',
        'classification_confidence',
        'extracted_fields',
        'metadata',
        'processing_status',
        'error_message',
    ];

    protected $casts = [
        'extracted_text' => 'array',
        'extracted_fields' => 'array',
        'metadata' => 'array',
        'classification_confidence' => 'decimal:4',
    ];

    /**
     * Obtener el documento analizado
     */
    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }

    /**
     * Scope para análisis completados
     */
    public function scopeCompleted($query)
    {
        return $query->where('processing_status', 'completed');
    }
}

