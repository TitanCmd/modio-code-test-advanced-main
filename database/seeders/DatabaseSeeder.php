<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\Mod;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $this->createTestData([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'testpassword',
        ]);

        $this->createTestData([]);
    }

    private function createTestData(array $userData): void {
        $user = User::factory()->create($userData);

        $games = Game::factory()->count(3)->create(['user_id' => $user->id]);

        foreach ($games as $game) {
            Mod::factory()->count(2)->create([
                'game_id' => $game->id,
                'user_id' => $user->id,
            ]);
        }

        $token = $user->createToken('seed')->plainTextToken;
        $this->command->info("Database seeded! Test user: {$user->email}, API token: {$token}");
    }
}
