<?php

namespace App\Jobs;

use App\Models\Empresa;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;

class EnviarEmailVerificacionEmpresaJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public Empresa $empresa,
        public string $token
    ) {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $verificationUrl = URL::temporarySignedRoute(
            'empresa.verify',
            now()->addDays(7),
            ['id' => $this->empresa->id, 'token' => $this->token]
        );

        Mail::send('emails.verificacion-empresa', [
            'empresa' => $this->empresa,
            'verificationUrl' => $verificationUrl,
        ], function ($message) {
            $message->to($this->empresa->email_corporativo)
                ->subject('Verifica tu empresa en el sistema');
        });
    }
}
