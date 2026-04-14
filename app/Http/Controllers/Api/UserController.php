<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(): JsonResponse
    {
        $users = User::with($this->relations())
            ->orderBy('user_id')
            ->paginate(15);

        return response()->json($users);
    }

    public function store(Request $request): JsonResponse
    {
        $user = User::create($this->validatedData($request));

        return response()->json($user->load($this->relations()), 201);
    }

    public function show(User $user): JsonResponse
    {
        return response()->json($user->load($this->relations()));
    }

    public function update(Request $request, User $user): JsonResponse
    {
        $user->update($this->validatedData($request, $user));

        return response()->json($user->fresh()->load($this->relations()));
    }

    public function destroy(User $user): Response
    {
        $user->delete();

        return response()->noContent();
    }

    private function validatedData(Request $request, ?User $user = null): array
    {
        $passwordRules = $user === null ? ['required', 'string', 'min:8'] : ['sometimes', 'string', 'min:8'];

        return $request->validate([
            'name' => [$user ? 'sometimes' : 'required', 'string', 'max:255'],
            'email' => [
                $user ? 'sometimes' : 'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user?->user_id, 'user_id'),
            ],
            'password' => $passwordRules,
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'status' => [$user ? 'sometimes' : 'required', 'string', 'max:50'],
        ]);
    }

    private function relations(): array
    {
        return ['doctor', 'patient', 'staff'];
    }
}
