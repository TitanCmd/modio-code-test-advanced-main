<?php

namespace App\Repositories;

use App\Models\User;

class UserRepository extends BaseRepository
{
    public function __construct(User $user)
    {
        parent::__construct($user);
    }

    public function findByEmail(string $email): ?User
    {
        $user = $this->query()->where('email', $email)->first();

        return $user instanceof User ? $user : null;
    }
}
