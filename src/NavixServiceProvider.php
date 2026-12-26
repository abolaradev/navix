<?php

namespace Abolaradev\Navix;

use Illuminate\Support\ServiceProvider;
use Abolaradev\Navix\Commands\NavixCommand;
use Abolaradev\Navix\Services\NavixManager;

class NavixServiceProvider extends ServiceProvider
{    
     /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(Navix::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Boot the navigation file
        NavixManager::boot();
  
        // Publishing is only available when running from the console
        if (! $this->app->runningInConsole()) {
            return;
        }

        // Register the package Artisan commands
        $this->commands([
            NavixCommand::class
        ]);
    }
}
