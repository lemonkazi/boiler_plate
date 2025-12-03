<?php

namespace App\Domain\Repositories;

use App\Domain\Entities\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

/**
 * Product Repository Interface
 *
 * SOLID: Dependency Inversion Principle (DIP) & Interface Segregation Principle (ISP)
 * This interface defines the contract for product data operations,
 * allowing high-level modules to depend on abstractions rather than concrete implementations.
 */
interface ProductRepositoryInterface
{
    /**
     * Get all products with pagination
     */
    public function getAllPaginated(int $perPage = 15): LengthAwarePaginator;

    /**
     * Get all products
     */
    public function getAll(): Collection;

    /**
     * Find a product by ID
     */
    public function findById(int $id): ?Product;

    /**
     * Create a new product
     */
    public function create(array $data): Product;

    /**
     * Update a product
     */
    public function update(int $id, array $data): bool;

    /**
     * Delete a product
     */
    public function delete(int $id): bool;

    /**
     * Get active products
     */
    public function getActiveProducts(): Collection;
}

