<?php

namespace App\Services;

use App\Jobs\GenerateAdmissionLetterJob;
use App\Jobs\SendDecisionEmailJob;
use App\Models\Application;
use App\Models\Bursary;
use App\Models\StudentPayment;
use Illuminate\Http\Request;

class AdmissionService
{
    public function __construct(
        private EligibilityService $eligibilityService,
        private AuditService $auditService
    ) {}

    public function approve(
        Application $application,
        array $paymentData,
        ?array $bursaryData,
        int $officerId,
        ?Request $request = null
    ): Application {
        $eligibility = $this->eligibilityService->check($application);

        if (!$eligibility['eligible'] && !$application->eligibility_override) {
            throw new \RuntimeException('Applicant does not meet eligibility requirements: ' . $eligibility['reason']);
        }

        $admissionNumber = 'ADM-' . date('Y') . '-' . str_pad($application->id, 5, '0', STR_PAD_LEFT);

        $oldValues = $application->only(['status', 'admission_number', 'reviewed_by', 'reviewed_at']);

        $application->update([
            'status'           => 'ADMITTED',
            'admission_number' => $admissionNumber,
            'reviewed_by'      => $officerId,
            'reviewed_at'      => now(),
            'decision_reason'  => null,
        ]);

        if (!empty($paymentData)) {
            foreach ($paymentData as $item) {
                StudentPayment::create([
                    'application_id'  => $application->id,
                    'payment_item_id' => $item['payment_item_id'],
                    'amount'          => $item['amount'],
                ]);
            }
        } else {
            $programme = $application->programme()->with('paymentItems')->first();
            foreach ($programme->paymentItems as $paymentItem) {
                $amount = $paymentItem->pivot->override_amount ?? $paymentItem->default_amount;
                StudentPayment::create([
                    'application_id'  => $application->id,
                    'payment_item_id' => $paymentItem->id,
                    'amount'          => $amount,
                ]);
            }
        }

        if ($bursaryData) {
            Bursary::updateOrCreate(
                ['application_id' => $application->id],
                $bursaryData
            );
        }

        $this->auditService->log(
            'APPLICATION_APPROVED',
            $application,
            $officerId,
            \App\Models\User::class,
            $oldValues,
            $application->fresh()->only(['status', 'admission_number']),
            $request
        );

        GenerateAdmissionLetterJob::dispatch($application->fresh());

        return $application->fresh();
    }

    public function reject(
        Application $application,
        string $reason,
        int $officerId,
        ?Request $request = null
    ): Application {
        $oldValues = $application->only(['status', 'decision_reason']);

        $application->update([
            'status'          => 'REJECTED',
            'decision_reason' => $reason,
            'reviewed_by'     => $officerId,
            'reviewed_at'     => now(),
        ]);

        $this->auditService->log(
            'APPLICATION_REJECTED',
            $application,
            $officerId,
            \App\Models\User::class,
            $oldValues,
            $application->fresh()->only(['status', 'decision_reason']),
            $request
        );

        SendDecisionEmailJob::dispatch($application->fresh());

        return $application->fresh();
    }
}
