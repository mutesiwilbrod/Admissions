<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterApplicantRequest;
use App\Mail\ApplicationSubmittedMail;
use App\Models\Applicant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class ApplicantAuthController extends Controller
{
    public function register(RegisterApplicantRequest $request): JsonResponse
    {
        $applicant = Applicant::create([
            'first_name'    => $request->first_name,
            'last_name'     => $request->last_name,
            'email'         => $request->email,
            'password'      => Hash::make($request->password),
            'phone'         => $request->phone,
            'date_of_birth' => $request->date_of_birth,
            'nationality'   => $request->nationality,
            'national_id'   => $request->national_id,
        ]);

        $token = $applicant->createToken('applicant-token', ['role:applicant'])->plainTextToken;

        return response()->json([
            'message'   => 'Registration successful.',
            'applicant' => $applicant,
            'token'     => $token,
        ], 201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $applicant = Applicant::where('email', $request->email)->first();

        if (!$applicant || !Hash::check($request->password, $applicant->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        $token = $applicant->createToken('applicant-token', ['role:applicant'])->plainTextToken;

        return response()->json([
            'message'   => 'Login successful.',
            'applicant' => $applicant,
            'token'     => $token,
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out successfully.']);
    }
}
