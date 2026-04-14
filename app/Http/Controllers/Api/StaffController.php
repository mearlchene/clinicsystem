<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{
    public function index(): JsonResponse
    {
        $staff = Staff::with(['user'])
            ->orderBy('staff_id')
            ->paginate(15);

        return response()->json($staff);
    }

    public function store(Request $request): JsonResponse
    {
        $staff = Staff::create($this->validatedData($request));

        return response()->json($staff->load($this->relations()), 201);
    }

    public function show(Staff $staff): JsonResponse
    {
        return response()->json($staff->load($this->relations()));
    }

    public function update(Request $request, Staff $staff): JsonResponse
    {
        $staff->update($this->validatedData($request, $staff));

        return response()->json($staff->fresh()->load($this->relations()));
    }

    public function destroy(Staff $staff): Response
    {
        $staff->delete();

        return response()->noContent();
    }

    private function validatedData(Request $request, ?Staff $staff = null): array
    {
        return $request->validate([
            'user_id' => [
                $staff ? 'sometimes' : 'required',
                'integer',
                Rule::exists('users', 'user_id'),
                Rule::unique('staff', 'user_id')->ignore($staff?->staff_id, 'staff_id'),
            ],
            'position' => [$staff ? 'sometimes' : 'required', 'string', 'max:255'],
        ]);
    }

    private function relations(): array
    {
        return [
            'user',
            'sales.patient.user',
            'sales.details.medicine',
        ];
    }
}
