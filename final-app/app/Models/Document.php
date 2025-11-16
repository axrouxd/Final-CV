<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'original_filename',
        'stored_filename',
        'file_path',
        'mime_type',
        'file_size',
        'document_type',
        'description',
        'metadata',
        'is_processed',
    ];

    protected $casts = [
        'metadata' => 'array',
        'is_processed' => 'boolean',
        'file_size' => 'integer',
    ];

    /**
     * Obtener el usuario propietario del documento
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Obtener los análisis del documento
     */
    public function analyses(): HasMany
    {
        return $this->hasMany(DocumentAnalysis::class);
    }
}

