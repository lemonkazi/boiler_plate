<?php

namespace App\Http\Controllers\Web;

use App\Application\DTOs\ProductDTO;
use App\Application\Services\ProductService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Web\ProductRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Product Controller - Web
 *
 * SOLID: Single Responsibility Principle (SRP)
 * This controller is responsible only for handling web product management.
 *
 * SOLID: Dependency Inversion Principle (DIP)
 * Depends on ProductService for business logic.
 */
class ProductController extends Controller
{
    public function __construct(
        private readonly ProductService $productService
    ) {
    }

    /**
     * Display a listing of products
     */
    public function index(): View
    {
        $products = $this->productService->getAllProductsPaginated(15);
        return view('admin.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new product
     */
    public function create(): View
    {
        return view('admin.products.create');
    }

    /**
     * Store a newly created product
     */
    public function store(ProductRequest $request): RedirectResponse
    {
        $productDTO = ProductDTO::fromRequest($request);
        $this->productService->createProduct($productDTO);

        return redirect()->route('admin.products.index')
            ->with('success', 'Product created successfully.');
    }

    /**
     * Display the specified product
     */
    public function show(int $id): View
    {
        $product = $this->productService->findProduct($id);

        if (!$product) {
            abort(404, 'Product not found');
        }

        return view('admin.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified product
     */
    public function edit(int $id): View
    {
        $product = $this->productService->findProduct($id);

        if (!$product) {
            abort(404, 'Product not found');
        }

        return view('admin.products.edit', compact('product'));
    }

    /**
     * Update the specified product
     */
    public function update(ProductRequest $request, int $id): RedirectResponse
    {
        $productDTO = ProductDTO::fromRequest($request);
        $updated = $this->productService->updateProduct($id, $productDTO);

        if (!$updated) {
            abort(404, 'Product not found');
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified product
     */
    public function destroy(int $id): RedirectResponse
    {
        $deleted = $this->productService->deleteProduct($id);

        if (!$deleted) {
            abort(404, 'Product not found');
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Product deleted successfully.');
    }
}

