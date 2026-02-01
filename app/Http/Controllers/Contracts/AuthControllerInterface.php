<?php

namespace App\Http\Controllers\Contracts;

use App\Http\Requests\LoginRequest;
use Illuminate\Http\JsonResponse;

interface AuthControllerInterface
{
    public function token(LoginRequest $request): JsonResponse;
}
