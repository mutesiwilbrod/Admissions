<?php

namespace App\Jobs;

use App\Mail\AdmissionDecisionMail;
use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendDecisionEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Application $application) {}

    public function handle(): void
    {
        $application = $this->application->load(['applicant', 'programme', 'intake']);
        Mail::to($application->applicant->email)
            ->send(new AdmissionDecisionMail($application));
    }
}
