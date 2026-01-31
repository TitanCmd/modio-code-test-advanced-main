<?php

namespace App\Repositories;

use App\Models\Game;
use App\Models\Mod;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ModRepository extends BaseRepository
{
    public function __construct(Mod $mod)
    {
        parent::__construct($mod);
    }

    public function paginateForGame(Game $game, int $perPage = 15): LengthAwarePaginator
    {
        return $this->query()->where('game_id', $game->id)->paginate($perPage);
    }
}
