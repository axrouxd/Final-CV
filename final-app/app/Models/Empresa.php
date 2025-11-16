<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Empresa extends Model
{
    use HasFactory;

    protected $fillable = [
        'ruc',
        'razon_social',
        'nombre_comercial',
        'email_corporativo',
        'telefono_fijo',
        'telefono_movil',
        'sector',
        'tamano_empresa',
        'direccion',
        'email_verification_token',
        'email_verified_at',
        'plan',
        'ofertas_disponibles',
        'activa',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'activa' => 'boolean',
    ];

    /**
     * Generar token de verificación
     */
    public function generateVerificationToken(): string
    {
        $token = Str::random(64);
        $this->update(['email_verification_token' => hash('sha256', $token)]);
        return $token;
    }

    /**
     * Relación con Users (reclutadores)
     */
    public function usuarios(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Verificar si tiene ofertas disponibles
     */
    public function tieneOfertasDisponibles(): bool
    {
        return $this->ofertas_disponibles > 0;
    }

    /**
     * Consumir oferta disponible
     */
    public function consumirOferta(): bool
    {
        if ($this->tieneOfertasDisponibles()) {
            $this->decrement('ofertas_disponibles');
            return true;
        }
        return false;
    }

    /**
     * Determinar si el email de la empresa ha sido verificado
     */
    public function hasVerifiedEmail(): bool
    {
        return !is_null($this->email_verified_at);
    }

    /**
     * Marcar el email de la empresa como verificado
     */
    public function markEmailAsVerified(): bool
    {
        return $this->forceFill([
            'email_verified_at' => $this->freshTimestamp(),
        ])->save();
    }
}
