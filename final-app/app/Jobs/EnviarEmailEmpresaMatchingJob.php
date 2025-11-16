<?php

namespace App\Jobs;

use App\Models\Matching;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EnviarEmailEmpresaMatchingJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public Matching $matching;
    public User $usuario;

    public function __construct(Matching $matching, User $usuario)
    {
        $this->matching = $matching;
        $this->usuario = $usuario;
    }

    public function handle(): void
    {
        try {
            $resume = $this->matching->resume;
            $jobPosting = $this->matching->jobPosting;

            Mail::send('emails.nuevo-candidato-empresa', [
                'matching' => $this->matching,
                'resume' => $resume,
                'jobPosting' => $jobPosting,
                'usuario' => $this->usuario,
            ], function ($message) {
                $message->to($this->usuario->email, $this->usuario->name)
                        ->subject('¡Nuevo candidato destacado para tu oferta!');
            });

            Log::info('Email de matching enviado a empresa', [
                'usuario_id' => $this->usuario->id,
                'matching_id' => $this->matching->id,
            ]);
        } catch (\Exception $e) {
            Log::error('Error enviando email de matching a empresa', [
                'usuario_id' => $this->usuario->id,
                'matching_id' => $this->matching->id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
