<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ModBelongsToGame
{
    public function handle(Request $request, Closure $next): Response
    {
        $mod = $request->route('mod');
        $game = $request->route('game');

        if (! $mod || ! $game) {
            return $next($request);
        }

        if ($mod->game_id !== $game->id) {
            throw new NotFoundHttpException;
        }

        return $next($request);
    }
}
