<?php

namespace App\Services;

use App\Models\Game;
use App\Repositories\GameRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;

class GameService
{
    public function __construct(
        private GameRepository $gameRepository
    ) {}

    public function browse(int $perPage = 15): LengthAwarePaginator
    {
        return $this->gameRepository->paginate($perPage);
    }

    public function create(array $data): Game
    {
        return $this->gameRepository->create(array_merge($data, [
            'user_id' => Auth::id(),
        ]));
    }

    public function find(int $id): ?Game
    {
        $game = $this->gameRepository->find($id);

        return $game instanceof Game ? $game : null;
    }

    public function update(Game $game, array $data): bool
    {
        return $this->gameRepository->update($game, $data);
    }

    public function delete(Game $game): ?bool
    {
        return $this->gameRepository->delete($game);
    }
}
