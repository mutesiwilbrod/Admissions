<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Http\JsonResponse;

class StudentController extends Controller
{
    public function admitted(): JsonResponse
    {
        $students = Application::with(['applicant', 'programme', 'intake'])
            ->where('status', 'ADMITTED')
            ->paginate(15);

        return response()->json($students);
    }

    public function show($id): JsonResponse
    {
        $application = Application::with(['applicant', 'programme', 'intake', 'bursary', 'payments.paymentItem'])
            ->where('applicant_id', $id)
            ->where('status', 'ADMITTED')
            ->firstOrFail();

        return response()->json($application);
    }

    public function payments($id): JsonResponse
    {
        $application = Application::where('applicant_id', $id)
            ->where('status', 'ADMITTED')
            ->firstOrFail();

        $payments = $application->payments()->with('paymentItem')->get();

        return response()->json($payments);
    }
}
