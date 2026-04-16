<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Bursary;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BursaryController extends Controller
{
    public function assign(Request $request, Application $application): JsonResponse
    {
        $data = $request->validate([
            'type'       => ['required', 'in:FULL,PARTIAL'],
            'percentage' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'amount'     => ['nullable', 'numeric', 'min:0'],
            'notes'      => ['nullable', 'string'],
        ]);

        $bursary = Bursary::updateOrCreate(
            ['application_id' => $application->id],
            array_merge($data, ['application_id' => $application->id])
        );

        return response()->json(['message' => 'Bursary assigned.', 'bursary' => $bursary]);
    }
}
