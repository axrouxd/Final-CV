<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ModeloReentrenado
{
    use Dispatchable, SerializesModels;

    public array $metrics;

    /**
     * Create a new event instance.
     */
    public function __construct(array $metrics)
    {
        $this->metrics = $metrics;
    }
}
