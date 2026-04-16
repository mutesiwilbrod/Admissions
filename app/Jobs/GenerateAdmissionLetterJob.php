<?php

namespace App\Jobs;

use App\Models\Application;
use App\Services\AdmissionLetterService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GenerateAdmissionLetterJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Application $application) {}

    public function handle(AdmissionLetterService $service): void
    {
        $path = $service->generate($this->application);
        SendDecisionEmailJob::dispatch($this->application->fresh());
    }
}
