<?php

namespace App\Listeners;

use App\Events\UsuarioLogeado;
use Illuminate\Auth\Events\Login;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class DispararUsuarioLogeado implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Handle the event.
     */
    public function handle(Login $event): void
    {
        // Disparar nuestro evento personalizado cuando Laravel detecta un login
        event(new UsuarioLogeado($event->user));
    }
}
