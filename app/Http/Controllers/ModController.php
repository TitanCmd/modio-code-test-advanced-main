<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Contracts\ModControllerInterface;
use App\Http\Requests\StoreModRequest;
use App\Http\Requests\UpdateModRequest;
use App\Models\Game;
use App\Models\Mod;
use App\Services\ModService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ModController extends Controller implements ModControllerInterface
{
    public function __construct(
        private ModService $modService
    ) {}

    public function browse(Request $request, Game $game): JsonResponse
    {
        $mods = $this->modService->browse($game);

        return response()->json($mods);
    }

    public function create(StoreModRequest $request, Game $game): JsonResponse
    {
        $mod = $this->modService->create($game, $request->validated());

        return response()->json($mod, 201);
    }

    public function read(Request $request, Game $game, Mod $mod): JsonResponse
    {
        return response()->json($mod);
    }

    public function update(UpdateModRequest $request, Game $game, Mod $mod): JsonResponse
    {
        $this->authorize('update', $mod);

        $this->modService->update($mod, $request->validated());

        return response()->json($mod->fresh());
    }

    public function delete(Request $request, Game $game, Mod $mod): JsonResponse
    {
        $this->authorize('delete', $mod);

        $this->modService->delete($mod);

        return response()->json(null, 204);
    }
}
