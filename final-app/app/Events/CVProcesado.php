<?php

namespace App\Events;

use App\Models\JobPosting;
use App\Models\Resume;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CVProcesado implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Resume $resume;
    public ?JobPosting $jobPosting;
    public int $matchCount;

    /**
     * Create a new event instance.
     */
    public function __construct(Resume $resume, ?JobPosting $jobPosting = null, int $matchCount = 0)
    {
        $this->resume = $resume;
        $this->jobPosting = $jobPosting;
        $this->matchCount = $matchCount;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        if ($this->resume->user_id) {
            return [
                new PrivateChannel('user.' . $this->resume->user_id),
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
            'type' => 'cv.processed',
            'resume_id' => $this->resume->id,
            'status' => $this->resume->status,
            'match_count' => $this->matchCount,
            'message' => $this->matchCount > 0 
                ? "Tu CV fue analizado. Tienes {$this->matchCount} coincidencias con ofertas activas."
                : "Tu CV fue analizado exitosamente.",
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'cv.processed';
    }
}
