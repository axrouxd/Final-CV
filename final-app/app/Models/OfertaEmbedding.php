<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OfertaEmbedding extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_posting_id',
        'embedding',
        'model',
        'version',
    ];

    protected $casts = [
        'embedding' => 'array',
    ];

    /**
     * Obtener la oferta asociada
     */
    public function jobPosting(): BelongsTo
    {
        return $this->belongsTo(JobPosting::class);
    }
}
