<?php

namespace App\Listeners;

use App\Events\CVProcesado;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class EjecutarMatchingCV
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(CVProcesado $event): void
    {
        //
    }
}
