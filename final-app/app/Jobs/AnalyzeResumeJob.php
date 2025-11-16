<?php

namespace App\Jobs;

use App\Models\JobPosting;
use App\Models\Resume;
use App\Services\MLService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class AnalyzeResumeJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public Resume $resume,
        public JobPosting $jobPosting
    ) {}

    /**
     * Execute the job.
     */
    public function handle(MLService $mlService): void
    {
        $mlService->analyzeResumeAgainstJob($this->resume, $this->jobPosting);
    }
}

