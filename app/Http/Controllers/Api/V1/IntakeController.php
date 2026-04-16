<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreIntakeRequest;
use App\Http\Requests\UpdateIntakeRequest;
use App\Models\Intake;
use Illuminate\Http\JsonResponse;

class IntakeController extends Controller
{
    public function index(): JsonResponse
    {
        $intakes = Intake::with('programmes')->paginate(15);

        return response()->json($intakes);
    }

    public function store(StoreIntakeRequest $request): JsonResponse
    {
        $intake = Intake::create($request->safe()->only(['name', 'semester_start_date']));

        if ($request->has('programme_ids')) {
            $intake->programmes()->sync($request->programme_ids ?? []);
        }

        $intake->load('programmes');

        return response()->json([
            'message' => 'Intake created successfully.',
            'intake'  => $intake,
        ], 201);
    }

    public function show(Intake $intake): JsonResponse
    {
        $intake->load('programmes');

        return response()->json($intake);
    }

    public function update(UpdateIntakeRequest $request, Intake $intake): JsonResponse
    {
        $intake->update($request->safe()->only(['name', 'semester_start_date']));

        if ($request->has('programme_ids')) {
            $intake->programmes()->sync($request->programme_ids ?? []);
        }

        $intake->load('programmes');

        return response()->json([
            'message' => 'Intake updated successfully.',
            'intake'  => $intake,
        ]);
    }

    public function destroy(Intake $intake): JsonResponse
    {
        $intake->delete();

        return response()->json(['message' => 'Intake deleted successfully.']);
    }
}
