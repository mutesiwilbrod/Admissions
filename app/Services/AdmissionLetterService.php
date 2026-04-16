<?php

namespace App\Services;

use App\Models\Application;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class AdmissionLetterService
{
    public function generate(Application $application): string
    {
        $application->load(['applicant', 'programme', 'intake', 'bursary', 'payments.paymentItem']);

        $pdf = Pdf::loadView('pdf.admission-letter', [
            'application' => $application,
            'applicant'   => $application->applicant,
            'programme'   => $application->programme,
            'intake'      => $application->intake,
            'bursary'     => $application->bursary,
            'payments'    => $application->payments,
        ]);

        $filename = "ADM-{$application->admission_number}.pdf";
        $path = "admission-letters/{$filename}";

        Storage::put($path, $pdf->output());

        $application->update(['admission_letter_path' => $path]);

        return $path;
    }
}
