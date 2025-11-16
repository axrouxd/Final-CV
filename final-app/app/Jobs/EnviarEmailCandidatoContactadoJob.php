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

class EnviarEmailCandidatoContactadoJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public Matching $matching;
    public User $usuario;
    public ?string $mensajePersonalizado;

    public function __construct(Matching $matching, User $usuario, ?string $mensajePersonalizado = null)
    {
        $this->matching = $matching;
        $this->usuario = $usuario;
        $this->mensajePersonalizado = $mensajePersonalizado;
    }

    public function handle(): void
    {
        try {
            $resume = $this->matching->resume;
            $jobPosting = $this->matching->jobPosting;
            $empresa = $jobPosting->user->empresa;

            Mail::send('emails.candidato-contactado', [
                'resume' => $resume,
                'jobPosting' => $jobPosting,
                'empresa' => $empresa,
                'usuario' => $this->usuario,
                'mensajePersonalizado' => $this->mensajePersonalizado,
                'score' => round($this->matching->final_score * 100, 1),
            ], function ($message) use ($resume) {
                $message->to($resume->candidate_email, $resume->candidate_name)
                        ->subject('¡Una empresa está interesada en tu perfil!');
            });

            Log::info('Email de contacto enviado a candidato', [
                'candidate_email' => $resume->candidate_email,
                'matching_id' => $this->matching->id,
                'job_posting_id' => $jobPosting->id,
            ]);
        } catch (\Exception $e) {
            Log::error('Error enviando email de contacto a candidato', [
                'matching_id' => $this->matching->id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
