<?php

namespace App\Jobs;

use App\Models\Resume;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EnviarEmailCandidatoCVProcesadoJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public Resume $resume;
    public int $matchCount;

    public function __construct(Resume $resume, int $matchCount)
    {
        $this->resume = $resume;
        $this->matchCount = $matchCount;
    }

    public function handle(): void
    {
        try {
            Mail::send('emails.cv-procesado-candidato', [
                'resume' => $this->resume,
                'matchCount' => $this->matchCount,
            ], function ($message) {
                $message->to($this->resume->candidate_email)
                        ->subject('¡Tu CV ha sido procesado y analizado!');
            });
            Log::info("Email de CV procesado enviado a {$this->resume->candidate_email}. Coincidencias: {$this->matchCount}");
        } catch (\Exception $e) {
            Log::error("Error al enviar email de CV procesado a {$this->resume->candidate_email}", [
                'resume_id' => $this->resume->id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
