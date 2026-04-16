<?php

use App\Http\Controllers\Api\V1\AdmissionController;
use App\Http\Controllers\Api\V1\ApplicationController;
use App\Http\Controllers\Api\V1\Auth\ApplicantAuthController;
use App\Http\Controllers\Api\V1\Auth\OfficerAuthController;
use App\Http\Controllers\Api\V1\BursaryController;
use App\Http\Controllers\Api\V1\IntakeController;
use App\Http\Controllers\Api\V1\PaymentController;
use App\Http\Controllers\Api\V1\PaymentItemController;
use App\Http\Controllers\Api\V1\ProgrammeController;
use App\Http\Controllers\Api\V1\StudentController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Public auth
    Route::post('auth/applicant/register', [ApplicantAuthController::class, 'register']);
    Route::post('auth/applicant/login', [ApplicantAuthController::class, 'login']);
    Route::post('auth/officer/login', [OfficerAuthController::class, 'login']);

    // Public programme/intake info
    Route::get('programmes', [ProgrammeController::class, 'index']);
    Route::get('programmes/{programme}', [ProgrammeController::class, 'show']);
    Route::get('intakes', [IntakeController::class, 'index']);
    Route::get('intakes/{intake}', [IntakeController::class, 'show']);

    // Applicant-only routes
    Route::middleware(['auth:sanctum', 'role:applicant'])->group(function () {
        Route::post('auth/applicant/logout', [ApplicantAuthController::class, 'logout']);
        Route::get('applications', [ApplicationController::class, 'index']);
        Route::post('applications', [ApplicationController::class, 'store']);
        Route::get('applications/{id}', [ApplicationController::class, 'show']);
    });

    // Officer-only routes
    Route::middleware(['auth:sanctum', 'role:officer'])->group(function () {
        Route::post('auth/officer/logout', [OfficerAuthController::class, 'logout']);

        // Programme management
        Route::post('programmes', [ProgrammeController::class, 'store']);
        Route::put('programmes/{programme}', [ProgrammeController::class, 'update']);
        Route::patch('programmes/{programme}', [ProgrammeController::class, 'update']);
        Route::delete('programmes/{programme}', [ProgrammeController::class, 'destroy']);

        // Intake management
        Route::post('intakes', [IntakeController::class, 'store']);
        Route::put('intakes/{intake}', [IntakeController::class, 'update']);
        Route::patch('intakes/{intake}', [IntakeController::class, 'update']);
        Route::delete('intakes/{intake}', [IntakeController::class, 'destroy']);

        // Payment items
        Route::apiResource('payment-items', PaymentItemController::class);

        // Applications - officer view
        Route::get('officer/applications', [ApplicationController::class, 'index']);
        Route::post('applications/walkin', [ApplicationController::class, 'walkin']);
        Route::post('applications/{application}/approve', [AdmissionController::class, 'approve']);
        Route::post('applications/{application}/reject', [AdmissionController::class, 'reject']);
        Route::post('applications/{application}/bursary', [BursaryController::class, 'assign']);

        // Students
        Route::get('students/admitted', [StudentController::class, 'admitted']);
        Route::get('students/{id}', [StudentController::class, 'show']);
        Route::get('students/{id}/payments', [StudentController::class, 'payments']);

        // Payments
        Route::post('payments/confirm', [PaymentController::class, 'confirm']);
        Route::post('payments/initiate', [PaymentController::class, 'initiate']);
        Route::post('payments/webhook', [PaymentController::class, 'webhook']);

        // Admission letter
        Route::get('admission-letter/{student_id}', [AdmissionController::class, 'downloadLetter']);
    });
});
