<?php

namespace Laramailer;

use Illuminate\Support\ServiceProvider;

class LaramailerServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any package services.
     */
    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
    }
}
