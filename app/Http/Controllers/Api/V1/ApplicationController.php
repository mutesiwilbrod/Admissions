<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreApplicationRequest;
use App\Http\Requests\StoreWalkInApplicationRequest;
use App\Mail\ApplicationSubmittedMail;
use App\Models\Applicant;
use App\Models\Application;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class ApplicationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user instanceof \App\Models\User) {
            $applications = Application::with(['applicant', 'programme', 'intake'])
                ->paginate(15);
        } else {
            $applications = Application::with(['programme', 'intake'])
                ->where('applicant_id', $user->id)
                ->paginate(15);
        }

        return response()->json($applications);
    }

    public function store(StoreApplicationRequest $request): JsonResponse
    {
        $applicant = $request->user();

        $application = Application::create([
            'applicant_id'             => $applicant->id,
            'programme_id'             => $request->programme_id,
            'intake_id'                => $request->intake_id,
            'application_type'         => 'ONLINE',
            'status'                   => 'PENDING',
            'bio_data'                 => $request->bio_data,
            'education_background'     => $request->education_background,
            'work_experience'          => $request->work_experience,
            'preferred_payment_method' => $request->preferred_payment_method ?? 'PAY_ON_REPORTING',
        ]);

        $application->load(['programme', 'intake']);

        try {
            Mail::to($applicant->email)->send(new ApplicationSubmittedMail($application));
        } catch (\Throwable $e) {
            // Continue even if email fails
        }

        return response()->json([
            'message'     => 'Application submitted successfully.',
            'application' => $application,
        ], 201);
    }

    public function show(Request $request, $id): JsonResponse
    {
        $application = Application::with(['applicant', 'programme', 'intake', 'bursary', 'payments.paymentItem'])
            ->findOrFail($id);

        $user = $request->user();

        if ($user instanceof Applicant && $application->applicant_id !== $user->id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        return response()->json($application);
    }

    public function walkin(StoreWalkInApplicationRequest $request): JsonResponse
    {
        $applicant = Applicant::firstOrCreate(
            ['email' => $request->email],
            [
                'first_name'    => $request->first_name,
                'last_name'     => $request->last_name,
                'phone'         => $request->phone,
                'date_of_birth' => $request->date_of_birth,
                'nationality'   => $request->nationality,
                'national_id'   => $request->national_id,
                'password'      => Hash::make(\Illuminate\Support\Str::random(12)),
            ]
        );

        $application = Application::create([
            'applicant_id'             => $applicant->id,
            'programme_id'             => $request->programme_id,
            'intake_id'                => $request->intake_id,
            'application_type'         => 'WALK_IN',
            'status'                   => 'PENDING',
            'bio_data'                 => $request->bio_data,
            'education_background'     => $request->education_background,
            'work_experience'          => $request->work_experience,
            'preferred_payment_method' => $request->preferred_payment_method ?? 'PAY_ON_REPORTING',
        ]);

        $application->load(['applicant', 'programme', 'intake']);

        return response()->json([
            'message'     => 'Walk-in application created successfully.',
            'application' => $application,
        ], 201);
    }
}
