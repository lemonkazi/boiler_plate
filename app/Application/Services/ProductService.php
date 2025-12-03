<?php

namespace App\Application\Services;

use App\Application\DTOs\ProductDTO;
use App\Domain\Entities\Product;
use App\Domain\Repositories\ProductRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

/**
 * Product Service - Application Layer
 *
 * SOLID: Single Responsibility Principle (SRP)
 * This service handles business logic for product operations.
 *
 * SOLID: Dependency Inversion Principle (DIP)
 * Depends on ProductRepositoryInterface (abstraction) rather than concrete implementation.
 *
 * SOLID: Open/Closed Principle (OCP)
 * Open for extension (can add new methods) but closed for modification of existing logic.
 */
class ProductService
{
    public function __construct(
        private readonly ProductRepositoryInterface $productRepository
    ) {
    }

    /**
     * Get all products with pagination
     */
    public function getAllProductsPaginated(int $perPage = 15): LengthAwarePaginator
    {
        return $this->productRepository->getAllPaginated($perPage);
    }

    /**
     * Get all products
     */
    public function getAllProducts(): Collection
    {
        return $this->productRepository->getAll();
    }

    /**
     * Get active products only
     */
    public function getActiveProducts(): Collection
    {
        return $this->productRepository->getActiveProducts();
    }

    /**
     * Find product by ID
     */
    public function findProduct(int $id): ?Product
    {
        return $this->productRepository->findById($id);
    }

    /**
     * Create a new product
     */
    public function createProduct(ProductDTO $productDTO): Product
    {
        // Business logic can be added here (e.g., validation, notifications, etc.)
        return $this->productRepository->create($productDTO->toArray());
    }

    /**
     * Update a product
     */
    public function updateProduct(int $id, ProductDTO $productDTO): bool
    {
        // Business logic can be added here (e.g., price change notifications, etc.)
        return $this->productRepository->update($id, $productDTO->toArray());
    }

    /**
     * Delete a product
     */
    public function deleteProduct(int $id): bool
    {
        // Business logic can be added here (e.g., check if product is in orders, etc.)
        return $this->productRepository->delete($id);
    }

    /**
     * Toggle product active status
     */
    public function toggleProductStatus(int $id): bool
    {
        $product = $this->findProduct($id);

        if (!$product) {
            return false;
        }

        return $this->productRepository->update($id, [
            'is_active' => !$product->is_active,
        ]);
    }
}

