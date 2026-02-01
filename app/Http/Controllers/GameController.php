<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Contracts\GameControllerInterface;
use App\Http\Requests\StoreGameRequest;
use App\Http\Requests\UpdateGameRequest;
use App\Models\Game;
use App\Services\GameService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GameController extends Controller implements GameControllerInterface
{
    public function __construct(
        private GameService $gameService
    ) {}

    public function browse(Request $request): JsonResponse
    {
        $games = $this->gameService->browse();

        return response()->json($games);
    }

    public function create(StoreGameRequest $request): JsonResponse
    {
        $game = $this->gameService->create($request->validated());

        return response()->json($game, 201);
    }

    public function read(Request $request, Game $game): JsonResponse
    {
        return response()->json($game);
    }

    public function update(UpdateGameRequest $request, Game $game): JsonResponse
    {
        $this->authorize('update', $game);

        $this->gameService->update($game, $request->validated());

        return response()->json($game->fresh());
    }

    public function delete(Request $request, Game $game): JsonResponse
    {
        $this->authorize('delete', $game);

        $this->gameService->delete($game);

        return response()->json(null, 204);
    }
}
