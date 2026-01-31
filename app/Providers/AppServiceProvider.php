<?php

namespace App\Providers;

use App\Models\Game;
use App\Models\Mod;
use App\Repositories\GameRepository;
use App\Repositories\ModRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(GameRepository::class, function ($app) {
            return new GameRepository($app->make(Game::class));
        });

        $this->app->bind(ModRepository::class, function ($app) {
            return new ModRepository($app->make(Mod::class));
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
