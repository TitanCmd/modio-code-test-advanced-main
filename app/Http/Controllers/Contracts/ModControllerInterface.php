<?php

namespace App\Http\Controllers\Contracts;

use App\Http\Requests\StoreModRequest;
use App\Http\Requests\UpdateModRequest;
use App\Models\Game;
use App\Models\Mod;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * GameControllerInterface.
 */
interface ModControllerInterface
{
    public function browse(Request $request, Game $game): JsonResponse;

    public function create(StoreModRequest $request, Game $game): JsonResponse;

    public function read(Request $request, Game $game, Mod $mod): JsonResponse;

    public function update(UpdateModRequest $request, Game $game, Mod $mod): JsonResponse;

    public function delete(Request $request, Game $game, Mod $mod): JsonResponse;
}
