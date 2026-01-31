<?php

namespace App\Http\Controllers\Contracts;

use App\Http\Requests\StoreGameRequest;
use App\Http\Requests\UpdateGameRequest;
use App\Models\Game;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

interface GameControllerInterface
{
    public function browse(Request $request): JsonResponse;

    public function create(StoreGameRequest $request): JsonResponse;

    public function read(Request $request, Game $game): JsonResponse;

    public function update(UpdateGameRequest $request, Game $game): JsonResponse;

    public function delete(Request $request, Game $game): JsonResponse;
}
