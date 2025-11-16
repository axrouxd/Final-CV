<?php

namespace App\Jobs;

use App\Models\JobPosting;
use App\Models\Resume;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class EnviarEmailCandidatoOfertaJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public Resume $candidato,
        public JobPosting $jobPosting
    ) {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $email = $this->candidato->candidate_email;
        $nombre = $this->candidato->candidate_name;
        
        Mail::send('emails.nueva-oferta-candidato', [
            'candidato' => $this->candidato,
            'jobPosting' => $this->jobPosting,
            'nombre' => $nombre,
            'ofertaUrl' => route('job-postings.show', $this->jobPosting->id),
        ], function ($message) use ($email, $nombre) {
            $message->to($email, $nombre)
                ->subject('¡Nueva oferta que te interesa!');
        });
    }
}
