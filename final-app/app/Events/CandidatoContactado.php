<?php

namespace App\Events;

use App\Models\Matching;
use App\Models\User;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CandidatoContactado implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Matching $matching;
    public User $usuario;
    public ?string $mensajePersonalizado;

    /**
     * Create a new event instance.
     */
    public function __construct(Matching $matching, User $usuario, ?string $mensajePersonalizado = null)
    {
        $this->matching = $matching;
        $this->usuario = $usuario;
        $this->mensajePersonalizado = $mensajePersonalizado;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        // Notificar al candidato por su canal privado
        $resume = $this->matching->resume;
        if ($resume->user_id) {
            return [
                new PrivateChannel('user.' . $resume->user_id),
            ];
        }

        return [];
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        return [
            'type' => 'candidato.contactado',
            'matching_id' => $this->matching->id,
            'job_title' => $this->matching->jobPosting->title,
            'empresa' => $this->matching->jobPosting->user->empresa->nombre_comercial ?? 'Empresa',
            'mensaje' => 'Una empresa está interesada en tu perfil para la oferta: ' . $this->matching->jobPosting->title,
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'candidato.contactado';
    }
}
