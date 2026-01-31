<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\Mod;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Response;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ModTest extends TestCase
{
    use RefreshDatabase;

    public function test_browse_succeeds(): void
    {
        $game = Game::factory()->create();
        $mod = Mod::factory()->for($game)->create();

        $this
            ->getJson('api/games/'.$game->id.'/mods')
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure([
                'data' => [
                    [
                        'id',
                        'name',
                        'game_id',
                        'user_id',
                        'created_at',
                        'updated_at',
                    ],
                ],
                'links',
            ])
            ->assertJsonFragment([
                'id' => $mod->id,
            ]);
    }

    public function test_create_succeeds_while_authenticated(): void
    {
        Sanctum::actingAs(User::factory()->create(), ['*']);
        $game = Game::factory()->create();

        $this
            ->postJson('api/games/'.$game->id.'/mods', [
                'name' => 'Lightsaber',
            ])
            ->assertStatus(Response::HTTP_CREATED)
            ->assertJsonStructure([
                'id',
                'name',
                'game_id',
                'user_id',
                'created_at',
                'updated_at',
            ])
            ->assertJsonFragment([
                'name' => 'Lightsaber',
                // todo assert game is valid
                // todo assert user is valid
            ]);
    }

    public function test_read_succeeds(): void
    {
        Sanctum::actingAs(User::factory()->create(), ['*']);

        $gameResponse = $this->postJson('api/games', [
            'name' => 'Rogue Knight',
        ])->assertStatus(Response::HTTP_CREATED);

        $gameId = $gameResponse->json('id');

        $modResponse = $this->postJson('api/games/'.$gameId.'/mods', [
            'name' => 'Lightsaber',
        ])->assertStatus(Response::HTTP_CREATED);

        $modId = $modResponse->json('id');

        $this
            ->getJson('api/games/'.$gameId.'/mods/'.$modId)
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure([
                'id',
                'name',
                'game_id',
                'user_id',
                'created_at',
                'updated_at',
            ])
            ->assertJsonFragment([
                'name' => 'Lightsaber',
                // todo assert game is valid
                // todo assert user is valid
            ]);

    }

    public function test_create_fails_while_unauthenticated(): void
    {
        $game = Game::factory()->create();

        $this
            ->postJson('api/games/'.$game->id.'/mods', [
                'name' => 'Lightsaber',
            ])
            ->assertStatus(Response::HTTP_UNAUTHORIZED);
    }

    public function test_update_succeeds_while_authenticated(): void
    {
        Sanctum::actingAs(User::factory()->create(), ['*']);

        $gameResponse = $this->postJson('api/games', [
            'name' => 'Rogue Knight',
        ])->assertStatus(Response::HTTP_CREATED);

        $gameId = $gameResponse->json('id');

        $modResponse = $this->postJson('api/games/'.$gameId.'/mods', [
            'name' => 'Lightsaber',
        ])->assertStatus(Response::HTTP_CREATED);

        $modId = $modResponse->json('id');

        $this
            ->putJson('api/games/'.$gameId.'/mods/'.$modId, [
                'name' => 'Lightsabers (Full set)',
            ])
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure([
                'id',
                'name',
                'game_id',
                'user_id',
                'created_at',
                'updated_at',
            ])
            ->assertJsonFragment([
                'name' => 'Lightsabers (Full set)',
                // todo assert game is valid
                // todo assert user is valid
            ]);
    }

    public function test_update_fails_while_unauthenticated(): void
    {
        $mod = Mod::factory()->create();

        $this
            ->putJson('api/games/'.$mod->game_id.'/mods/'.$mod->id, [
                'name' => 'Lightsabers (Full set)',
            ])
            ->assertStatus(Response::HTTP_UNAUTHORIZED);
    }

    public function test_delete_succeeds_while_authenticated(): void
    {
        Sanctum::actingAs(User::factory()->create(), ['*']);

        $gameResponse = $this->postJson('api/games', [
            'name' => 'Rogue Knight',
        ]);

        $gameId = $gameResponse->json('id');

        $modResponse = $this->postJson('api/games/'.$gameId.'/mods', [
            'name' => 'Lightsaber',
        ])->assertStatus(Response::HTTP_CREATED);

        $modId = $modResponse->json('id');

        $this
            ->getJson('api/games/'.$gameId.'/mods/'.$modId)
            ->assertStatus(Response::HTTP_OK);

        $this
            ->deleteJson('api/games/'.$gameId.'/mods/'.$modId)
            ->assertStatus(Response::HTTP_NO_CONTENT);
    }

    public function test_delete_fails_while_unauthenticated(): void
    {
        $mod = Mod::factory()->create();

        $this
            ->deleteJson('api/games/'.$mod->game_id.'/mods/'.$mod->id)
            ->assertStatus(Response::HTTP_UNAUTHORIZED);
    }
}
