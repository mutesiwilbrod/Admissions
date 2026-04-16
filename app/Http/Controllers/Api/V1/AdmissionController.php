<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Services\AdmissionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdmissionController extends Controller
{
    public function __construct(private AdmissionService $admissionService) {}

    public function approve(Request $request, Application $application): JsonResponse
    {
        $request->validate([
            'eligibility_override'       => ['boolean'],
            'payments'                   => ['nullable', 'array'],
            'payments.*.payment_item_id' => ['integer', 'exists:payment_items,id'],
            'payments.*.amount'          => ['numeric', 'min:0'],
            'bursary'                    => ['nullable', 'array'],
            'bursary.type'               => ['required_with:bursary', 'in:FULL,PARTIAL'],
            'bursary.percentage'         => ['nullable', 'numeric', 'min:0', 'max:100'],
            'bursary.amount'             => ['nullable', 'numeric', 'min:0'],
            'bursary.notes'              => ['nullable', 'string'],
        ]);

        if ($request->eligibility_override) {
            $application->update(['eligibility_override' => true]);
        }

        try {
            $approved = $this->admissionService->approve(
                $application,
                $request->payments ?? [],
                $request->bursary,
                $request->user()->id,
                $request
            );

            return response()->json([
                'message'     => 'Application approved successfully.',
                'application' => $approved->load(['applicant', 'programme', 'intake', 'bursary', 'payments']),
            ]);
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function reject(Request $request, Application $application): JsonResponse
    {
        $request->validate([
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        $rejected = $this->admissionService->reject(
            $application,
            $request->reason,
            $request->user()->id,
            $request
        );

        return response()->json([
            'message'     => 'Application rejected.',
            'application' => $rejected,
        ]);
    }

    public function downloadLetter($studentId): \Symfony\Component\HttpFoundation\Response
    {
        $application = Application::where('applicant_id', $studentId)
            ->where('status', 'ADMITTED')
            ->whereNotNull('admission_letter_path')
            ->firstOrFail();

        if (!Storage::exists($application->admission_letter_path)) {
            return response()->json(['message' => 'Admission letter not yet generated.'], 404);
        }

        return Storage::response($application->admission_letter_path, 'AdmissionLetter.pdf');
    }
}
