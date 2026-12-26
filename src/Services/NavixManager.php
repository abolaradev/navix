<?php

namespace Abolaradev\Navix\Services;

class NavixManager
{
    /**
     * Register the navigation file
     *
     * @param  string $path
     * @return void
     */
    private static function loadNavigationFrom(string $path): void 
    {
        if(file_exists($path)){
            require $path;
        }
    }
    
    /**
     * Boot the Navix navigation.
     *
     * Defer loading the navigation until the application has booted
     * so that named routes are available for URL generation.
     *
     * Refresh the route name lookups before loading the navigation
     * definitions to resolve named routes correctly.
     *
     * @return void
     */
    public static function boot(): void
    {
        app()->booted(function () {
            $routes = app('router')->getRoutes();
            $routes->refreshNameLookups();
            self::loadNavigationFrom(base_path('routes/navix.php'));
        });
    }
}