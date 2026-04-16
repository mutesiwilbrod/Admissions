<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProgrammeRequest;
use App\Http\Requests\UpdateProgrammeRequest;
use App\Models\Programme;
use Illuminate\Http\JsonResponse;

class ProgrammeController extends Controller
{
    public function index(): JsonResponse
    {
        $programmes = Programme::with(['paymentItems', 'intakes'])
            ->paginate(15);

        return response()->json($programmes);
    }

    public function store(StoreProgrammeRequest $request): JsonResponse
    {
        $programme = Programme::create($request->validated());

        return response()->json([
            'message'   => 'Programme created successfully.',
            'programme' => $programme,
        ], 201);
    }

    public function show(Programme $programme): JsonResponse
    {
        $programme->load(['paymentItems', 'intakes']);

        return response()->json($programme);
    }

    public function update(UpdateProgrammeRequest $request, Programme $programme): JsonResponse
    {
        $programme->update($request->validated());

        return response()->json([
            'message'   => 'Programme updated successfully.',
            'programme' => $programme,
        ]);
    }

    public function destroy(Programme $programme): JsonResponse
    {
        $programme->delete();

        return response()->json(['message' => 'Programme deleted successfully.']);
    }
}
