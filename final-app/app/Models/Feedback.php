<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Feedback extends Model
{
    use HasFactory;

    protected $fillable = [
        'matching_id',
        'user_id',
        'resultado', // 'contratado', 'rechazado', 'entrevistado'
        'comentarios',
        'procesado_para_reentrenamiento',
    ];

    protected $casts = [
        'procesado_para_reentrenamiento' => 'boolean',
    ];

    /**
     * Obtener el matching asociado
     */
    public function matching(): BelongsTo
    {
        return $this->belongsTo(Matching::class);
    }

    /**
     * Obtener el usuario que dio el feedback
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope para feedbacks no procesados
     */
    public function scopeNoProcesados($query)
    {
        return $query->where('procesado_para_reentrenamiento', false);
    }

    /**
     * Scope para feedbacks por resultado
     */
    public function scopePorResultado($query, string $resultado)
    {
        return $query->where('resultado', $resultado);
    }
}
