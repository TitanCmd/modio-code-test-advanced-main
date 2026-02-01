<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function __construct(
        private UserRepository $userRepository
    ) {}

    /**
     * @param  array{email: string, password: string, device_name: string}  $data
     * @return array{token: string}
     *
     * @throws ValidationException
     */
    public function createToken(array $data): array
    {
        $user = $this->userRepository->findByEmail($data['email']);

        if (! $user instanceof User || ! Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        $plainTextToken = $user->createToken($data['device_name'])->plainTextToken;

        return ['token' => $plainTextToken];
    }
}
