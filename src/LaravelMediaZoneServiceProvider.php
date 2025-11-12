<?php

namespace OKamal\LaravelMediaZone;

use Illuminate\Support\ServiceProvider;
use OKamal\LaravelMediaZone\Services\MediaZoneService;

class LaravelMediaZoneServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any package services.
     */
    public function boot(): void
    {
        // Publish config
        $this->publishes([
            __DIR__ . '/../config/media-zone.php' => config_path('media-zone.php'),
        ], 'media-zone-config');

        // Publish migrations
        $this->publishes([
            __DIR__ . '/../database/migrations' => database_path('migrations'),
        ], 'media-zone-migrations');

        // Publish Vue component
        $this->publishes([
            __DIR__ . '/../resources/js/Components' => resource_path('js/Components/MediaZone'),
        ], 'media-zone-components');

        // Publish model config stub
        $this->publishes([
            __DIR__ . '/../stubs/MediaZoneConfig.stub' => app_path('MediaZone'),
        ], 'media-zone-stubs');

        // Load migrations
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');

        // Load routes
        if (config('media-zone.routes.enabled', true)) {
            $this->loadRoutesFrom(__DIR__ . '/../routes/media-zone.php');
        }
    }

    /**
     * Register any package services.
     */
    public function register(): void
    {
        // Merge config
        $this->mergeConfigFrom(
            __DIR__ . '/../config/media-zone.php',
            'media-zone'
        );

        // Register service
        $this->app->singleton(MediaZoneService::class, function ($app) {
            return new MediaZoneService();
        });

        if ($this->app->runningInConsole()) {
            $this->commands([
                \OKamal\LaravelMediaZone\Console\CleanupTempMediaCommand::class,
            ]);
        }
    }
}