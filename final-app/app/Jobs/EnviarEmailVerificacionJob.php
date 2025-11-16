<?php

namespace App\Jobs;

use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;

class EnviarEmailVerificacionJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public User $user,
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
            'verification.verify',
            now()->addDays(7),
            ['id' => $this->user->id, 'hash' => sha1($this->user->email)]
        );

        Mail::send('emails.verification', [
            'user' => $this->user,
            'verificationUrl' => $verificationUrl,
        ], function ($message) {
            $message->to($this->user->email)
                ->subject('Verifica tu correo electrónico');
        });
    }
}
