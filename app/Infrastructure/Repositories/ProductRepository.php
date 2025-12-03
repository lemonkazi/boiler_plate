<?php

namespace App\Infrastructure\Repositories;

use App\Domain\Entities\Product;
use App\Domain\Repositories\ProductRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

/**
 * Product Repository Implementation
 *
 * SOLID: Dependency Inversion Principle (DIP)
 * This concrete implementation handles all database operations for products,
 * implementing the ProductRepositoryInterface contract.
 *
 * SOLID: Single Responsibility Principle (SRP)
 * This class is responsible only for data persistence operations.
 */
class ProductRepository implements ProductRepositoryInterface
{
    /**
     * Get all products with pagination
     */
    public function getAllPaginated(int $perPage = 15): LengthAwarePaginator
    {
        return Product::orderBy('created_at', 'desc')->paginate($perPage);
    }

    /**
     * Get all products
     */
    public function getAll(): Collection
    {
        return Product::orderBy('created_at', 'desc')->get();
    }

    /**
     * Find a product by ID
     */
    public function findById(int $id): ?Product
    {
        return Product::find($id);
    }

    /**
     * Create a new product
     */
    public function create(array $data): Product
    {
        return Product::create($data);
    }

    /**
     * Update a product
     */
    public function update(int $id, array $data): bool
    {
        $product = $this->findById($id);

        if (!$product) {
            return false;
        }

        return $product->update($data);
    }

    /**
     * Delete a product
     */
    public function delete(int $id): bool
    {
        $product = $this->findById($id);

        if (!$product) {
            return false;
        }

        return $product->delete();
    }

    /**
     * Get active products
     */
    public function getActiveProducts(): Collection
    {
        return Product::where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->get();
    }
}

