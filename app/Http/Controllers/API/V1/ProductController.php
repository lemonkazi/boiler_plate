<?php

namespace App\Http\Controllers\API\V1;

use App\Application\DTOs\ProductDTO;
use App\Application\Services\ProductService;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\V1\StoreProductRequest;
use App\Http\Requests\API\V1\UpdateProductRequest;
use App\Http\Resources\V1\ProductCollection;
use App\Http\Resources\V1\ProductResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Product Controller - API V1
 *
 * SOLID: Single Responsibility Principle (SRP)
 * This controller is responsible only for handling product-related HTTP requests.
 *
 * SOLID: Dependency Inversion Principle (DIP)
 * Depends on ProductService (abstraction) for business logic.
 */
class ProductController extends Controller
{
    public function __construct(
        private readonly ProductService $productService
    ) {
    }

    /**
     * Display a listing of products
     *
     * @param Request $request
     * @return ProductCollection
     */
    public function index(Request $request): ProductCollection
    {
        $perPage = $request->get('per_page', 15);
        $products = $this->productService->getAllProductsPaginated($perPage);

        return new ProductCollection($products);
    }

    /**
     * Store a newly created product
     *
     * @param StoreProductRequest $request
     * @return JsonResponse
     */
    public function store(StoreProductRequest $request): JsonResponse
    {
        $productDTO = ProductDTO::fromRequest($request);
        $product = $this->productService->createProduct($productDTO);

        return response()->json([
            'message' => 'Product created successfully',
            'data' => new ProductResource($product),
        ], 201);
    }

    /**
     * Display the specified product
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        $product = $this->productService->findProduct($id);

        if (!$product) {
            return response()->json([
                'message' => 'Product not found',
            ], 404);
        }

        return response()->json([
            'data' => new ProductResource($product),
        ]);
    }

    /**
     * Update the specified product
     *
     * @param UpdateProductRequest $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(UpdateProductRequest $request, int $id): JsonResponse
    {
        $productDTO = ProductDTO::fromRequest($request);
        $updated = $this->productService->updateProduct($id, $productDTO);

        if (!$updated) {
            return response()->json([
                'message' => 'Product not found',
            ], 404);
        }

        $product = $this->productService->findProduct($id);

        return response()->json([
            'message' => 'Product updated successfully',
            'data' => new ProductResource($product),
        ]);
    }

    /**
     * Remove the specified product
     *
     * @param int $id
     * @return JsonResponse
     */
    public function destroy(int $id): JsonResponse
    {
        $deleted = $this->productService->deleteProduct($id);

        if (!$deleted) {
            return response()->json([
                'message' => 'Product not found',
            ], 404);
        }

        return response()->json([
            'message' => 'Product deleted successfully',
        ]);
    }
}

