<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Response;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class GameTest extends TestCase
{
    use RefreshDatabase;

    public function test_browse_succeeds(): void
    {
        Game::factory()->count(1)->create();

        $this
            ->getJson('api/games')
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure([
                'data' => [
                    [
                        'id',
                        'name',
                        'user_id',
                        'created_at',
                        'updated_at',
                    ],
                ],
                'links',
            ]);
    }

    public function test_create_accepts_form_urlencoded_and_returns_json(): void
    {
        Sanctum::actingAs(User::factory()->create(), ['*']);

        $this
            ->post('api/games', ['name' => 'Rogue Knight'], [
                'Content-Type' => 'application/x-www-form-urlencoded',
            ])
            ->assertStatus(Response::HTTP_CREATED)
            ->assertHeader('Content-Type', 'application/json')
            ->assertJsonFragment(['name' => 'Rogue Knight']);
    }

    public function test_validation_errors_return_json_even_without_accept_header(): void
    {
        Sanctum::actingAs(User::factory()->create(), ['*']);

        $this
            ->post('api/games', [], [
                'Content-Type' => 'application/x-www-form-urlencoded',
            ])
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertHeader('Content-Type', 'application/json')
            ->assertJsonStructure(['message', 'errors']);
    }

    public function test_create_succeeds_while_authenticated(): void
    {
        Sanctum::actingAs(User::factory()->create(), ['*']);

        $this
            ->postJson('api/games', [
                'name' => 'Rogue Knight',
            ])
            ->assertStatus(Response::HTTP_CREATED)
            ->assertJsonStructure([
                'id',
                'name',
                'user_id',
                'created_at',
                'updated_at',
            ])
            ->assertJsonFragment([
                'name' => 'Rogue Knight',
            ]);
    }

    public function test_read_succeeds(): void
    {
        Sanctum::actingAs(User::factory()->create(), ['*']);

        $response = $this->postJson('api/games', [
            'name' => 'Rogue Knight',
        ]);

        $this
            ->getJson('api/games/'.$response->json('id'))
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure([
                'id',
                'name',
                'user_id',
                'created_at',
                'updated_at',
            ])
            ->assertJsonFragment([
                'name' => 'Rogue Knight',
            ]);
    }

    public function test_create_fails_while_unauthenticated(): void
    {
        $this
            ->postJson('api/games', [
                'name' => 'Rogue Knight',
            ])
            ->assertStatus(Response::HTTP_UNAUTHORIZED);
    }

    public function test_update_succeeds_while_authenticated(): void
    {
        Sanctum::actingAs(User::factory()->create(), ['*']);

        $response = $this->postJson('api/games', [
            'name' => 'Rogue Knight',
        ]);

        $this
            ->putJson('api/games/'.$response->json('id'), [
                'name' => 'Rogue Knight Remastered',
            ])
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure([
                'id',
                'name',
                'user_id',
                'created_at',
                'updated_at',
            ])
            ->assertJsonFragment([
                'name' => 'Rogue Knight Remastered',
            ]);
    }

    public function test_update_fails_while_unauthenticated(): void
    {
        $game = Game::factory()->create();

        $this
            ->putJson('api/games/'.$game->id, [
                'name' => 'Rogue Knight Remastered',
            ])
            ->assertStatus(Response::HTTP_UNAUTHORIZED);
    }

    public function test_delete_succeeds_while_authenticated(): void
    {
        Sanctum::actingAs(User::factory()->create(), ['*']);

        $response = $this->postJson('api/games', [
            'name' => 'Rogue Knight',
        ]);

        $this
            ->getJson('api/games/'.$response->json('id'))
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure([
                'id',
                'name',
                'user_id',
                'created_at',
                'updated_at',
            ])
            ->assertJsonFragment([
                'name' => 'Rogue Knight',
            ]);

        $this
            ->deleteJson('api/games/'.$response->json('id'))
            ->assertStatus(Response::HTTP_NO_CONTENT);
    }

    public function test_delete_fails_while_unauthenticated(): void
    {
        $game = Game::factory()->create();

        $this
            ->deleteJson('api/games/'.$game->id)
            ->assertStatus(Response::HTTP_UNAUTHORIZED);
    }

    public function test_update_fails_when_non_creator_attempts_update(): void
    {
        $creator = User::factory()->create();
        $otherUser = User::factory()->create();
        $game = Game::factory()->create(['user_id' => $creator->id]);
        $originalName = $game->name;

        Sanctum::actingAs($otherUser, ['*']);

        $this
            ->putJson('api/games/'.$game->id, [
                'name' => 'Hijacked Name',
            ])
            ->assertStatus(Response::HTTP_FORBIDDEN);

        $this->assertSame($originalName, $game->fresh()->name);
    }

    public function test_delete_fails_when_non_creator_attempts_delete(): void
    {
        $creator = User::factory()->create();
        $otherUser = User::factory()->create();
        $game = Game::factory()->create(['user_id' => $creator->id]);

        Sanctum::actingAs($otherUser, ['*']);

        $this
            ->deleteJson('api/games/'.$game->id)
            ->assertStatus(Response::HTTP_FORBIDDEN);

        $this->assertNotNull(Game::find($game->id));
    }
}
