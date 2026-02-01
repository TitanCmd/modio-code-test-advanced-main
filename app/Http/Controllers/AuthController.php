<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Contracts\AuthControllerInterface;
use App\Http\Requests\LoginRequest;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller implements AuthControllerInterface
{
    public function __construct(
        private AuthService $authService
    ) {}

    public function token(LoginRequest $request): JsonResponse
    {
        $payload = $this->authService->createToken($request->validated());

        return response()->json($payload);
    }
}
