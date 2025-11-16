<?php

namespace App\Events;

use App\Models\Matching;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MatchingAltoScore implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Matching $matching;

    /**
     * Create a new event instance.
     */
    public function __construct(Matching $matching)
    {
        $this->matching = $matching;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        // Obtener el ID de la empresa a través de la oferta
        $empresaId = $this->matching->jobPosting->user->empresa_id ?? null;
        
        if ($empresaId) {
            return [
                new PrivateChannel('empresa.' . $empresaId . '.notificaciones'),
            ];
        }

        return [];
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        $resume = $this->matching->resume;
        $jobPosting = $this->matching->jobPosting;

        return [
            'matching_id' => $this->matching->id,
            'type' => 'nuevo.candidato',
            'candidate_name' => $resume->candidate_name,
            'job_title' => $jobPosting->title,
            'score' => round($this->matching->final_score * 100, 2), // Score en porcentaje
            'skills_preview' => array_slice($resume->skills ?? [], 0, 5), // Primeras 5 habilidades
            'similarity_score' => round($this->matching->similarity_score * 100, 2),
            'ml_score' => $this->matching->ml_score ? round($this->matching->ml_score * 100, 2) : null,
            'created_at' => $this->matching->created_at->toDateTimeString(),
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'nuevo.match';
    }
}
