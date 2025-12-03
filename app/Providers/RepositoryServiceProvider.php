<?php

namespace App\Providers;

use App\Domain\Repositories\ProductRepositoryInterface;
use App\Infrastructure\Repositories\ProductRepository;
use Illuminate\Support\ServiceProvider;

/**
 * Repository Service Provider
 *
 * SOLID: Dependency Inversion Principle (DIP)
 * This provider binds repository interfaces to their concrete implementations,
 * allowing the application to depend on abstractions rather than concrete classes.
 *
 * This follows the Dependency Injection pattern and makes the code more testable
 * and maintainable.
 */
class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Bind ProductRepositoryInterface to ProductRepository
        // This allows us to inject ProductRepositoryInterface in constructors
        // and Laravel will automatically resolve it to ProductRepository
        $this->app->bind(
            ProductRepositoryInterface::class,
            ProductRepository::class
        );

        // Add more repository bindings here as needed
        // Example:
        // $this->app->bind(
        //     UserRepositoryInterface::class,
        //     UserRepository::class
        // );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}

