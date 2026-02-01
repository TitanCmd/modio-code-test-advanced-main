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
        $user = User::factory()->create();
        Sanctum::actingAs($user, ['*']);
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
                'game_id' => $game->id,
                'user_id' => $user->id,
            ]);
    }

    public function test_read_succeeds(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user, ['*']);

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
                'game_id' => $gameId,
                'user_id' => $user->id,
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
        $user = User::factory()->create();
        Sanctum::actingAs($user, ['*']);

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
                'game_id' => $gameId,
                'user_id' => $user->id,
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

    public function test_read_returns_404_when_mod_does_not_belong_to_game(): void
    {
        $gameA = Game::factory()->create();
        $gameB = Game::factory()->create();
        $modOfGameB = Mod::factory()->for($gameB)->create();

        $this
            ->getJson('api/games/'.$gameA->id.'/mods/'.$modOfGameB->id)
            ->assertStatus(Response::HTTP_NOT_FOUND);
    }

    public function test_update_returns_404_when_mod_does_not_belong_to_game(): void
    {
        Sanctum::actingAs(User::factory()->create(), ['*']);
        $gameA = Game::factory()->create();
        $gameB = Game::factory()->create();
        $modOfGameB = Mod::factory()->for($gameB)->create();

        $this
            ->putJson('api/games/'.$gameA->id.'/mods/'.$modOfGameB->id, [
                'name' => 'Hijacked',
            ])
            ->assertStatus(Response::HTTP_NOT_FOUND);
    }

    public function test_delete_returns_404_when_mod_does_not_belong_to_game(): void
    {
        Sanctum::actingAs(User::factory()->create(), ['*']);
        $gameA = Game::factory()->create();
        $gameB = Game::factory()->create();
        $modOfGameB = Mod::factory()->for($gameB)->create();

        $this
            ->deleteJson('api/games/'.$gameA->id.'/mods/'.$modOfGameB->id)
            ->assertStatus(Response::HTTP_NOT_FOUND);
    }

    public function test_update_succeeds_when_game_creator_updates_mod(): void
    {
        $gameCreator = User::factory()->create();
        $modCreator = User::factory()->create();
        $game = Game::factory()->create(['user_id' => $gameCreator->id]);
        $mod = Mod::factory()->for($game)->create(['user_id' => $modCreator->id]);

        Sanctum::actingAs($gameCreator, ['*']);

        $this
            ->putJson('api/games/'.$game->id.'/mods/'.$mod->id, [
                'name' => 'Updated by game creator',
            ])
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonFragment(['name' => 'Updated by game creator']);

        $this->assertSame('Updated by game creator', $mod->fresh()->name);
    }

    public function test_delete_succeeds_when_game_creator_deletes_mod(): void
    {
        $gameCreator = User::factory()->create();
        $modCreator = User::factory()->create();
        $game = Game::factory()->create(['user_id' => $gameCreator->id]);
        $mod = Mod::factory()->for($game)->create(['user_id' => $modCreator->id]);

        Sanctum::actingAs($gameCreator, ['*']);

        $this
            ->deleteJson('api/games/'.$game->id.'/mods/'.$mod->id)
            ->assertStatus(Response::HTTP_NO_CONTENT);

        $this->assertNull(Mod::find($mod->id));
    }

    public function test_update_succeeds_when_mod_creator_updates_mod(): void
    {
        $gameCreator = User::factory()->create();
        $modCreator = User::factory()->create();
        $game = Game::factory()->create(['user_id' => $gameCreator->id]);
        $mod = Mod::factory()->for($game)->create(['user_id' => $modCreator->id]);

        Sanctum::actingAs($modCreator, ['*']);

        $this
            ->putJson('api/games/'.$game->id.'/mods/'.$mod->id, [
                'name' => 'Updated by mod creator',
            ])
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonFragment(['name' => 'Updated by mod creator']);
    }

    public function test_update_fails_when_non_creator_attempts_update(): void
    {
        $gameCreator = User::factory()->create();
        $modCreator = User::factory()->create();
        $otherUser = User::factory()->create();
        $game = Game::factory()->create(['user_id' => $gameCreator->id]);
        $mod = Mod::factory()->for($game)->create(['user_id' => $modCreator->id]);
        $originalName = $mod->name;

        Sanctum::actingAs($otherUser, ['*']);

        $this
            ->putJson('api/games/'.$game->id.'/mods/'.$mod->id, [
                'name' => 'Hijacked',
            ])
            ->assertStatus(Response::HTTP_FORBIDDEN);

        $this->assertSame($originalName, $mod->fresh()->name);
    }

    public function test_delete_fails_when_non_creator_attempts_delete(): void
    {
        $gameCreator = User::factory()->create();
        $modCreator = User::factory()->create();
        $otherUser = User::factory()->create();
        $game = Game::factory()->create(['user_id' => $gameCreator->id]);
        $mod = Mod::factory()->for($game)->create(['user_id' => $modCreator->id]);

        Sanctum::actingAs($otherUser, ['*']);

        $this
            ->deleteJson('api/games/'.$game->id.'/mods/'.$mod->id)
            ->assertStatus(Response::HTTP_FORBIDDEN);

        $this->assertNotNull(Mod::find($mod->id));
    }
}
