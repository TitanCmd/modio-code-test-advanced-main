<?php

namespace App\Services;

use App\Models\Game;
use App\Models\Mod;
use App\Repositories\ModRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;

class ModService
{
    public function __construct(
        private ModRepository $modRepository
    ) {}

    public function browse(Game $game, int $perPage = 15): LengthAwarePaginator
    {
        return $this->modRepository->paginateForGame($game, $perPage);
    }

    public function create(Game $game, array $data): Mod
    {
        return $this->modRepository->create(array_merge($data, [
            'game_id' => $game->id,
            'user_id' => Auth::id(),
        ]));
    }

    public function find(int $id): ?Mod
    {
        $mod = $this->modRepository->find($id);

        return $mod instanceof Mod ? $mod : null;
    }

    public function update(Mod $mod, array $data): bool
    {
        return $this->modRepository->update($mod, $data);
    }

    public function delete(Mod $mod): ?bool
    {
        return $this->modRepository->delete($mod);
    }
}
