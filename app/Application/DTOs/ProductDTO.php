<?php

namespace App\Application\DTOs;

use Illuminate\Http\Request;
/**
 * Product Data Transfer Object
 *
 * SOLID: Single Responsibility Principle (SRP)
 * This DTO is responsible only for transferring product data between layers,
 * ensuring data integrity and type safety.
 *
 * DTOs help to decouple the domain layer from the presentation layer.
 */
class ProductDTO
{
    public function __construct(
        public readonly string $name,
        public readonly ?string $description,
        public readonly float $price,
        public readonly int $stock,
        public readonly bool $is_active = true,
    ) {
    }

    /**
     * Create DTO from array
     */
    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            description: $data['description'] ?? null,
            price: (float) $data['price'],
            stock: (int) $data['stock'],
            is_active: (bool) ($data['is_active'] ?? false),
        );
    }

    /**
     * Create DTO from request
     */
    public static function fromRequest(Request $request): self
    {
        return self::fromArray($request->all());
    }

    /**
     * Convert DTO to array
     */
    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'description' => $this->description,
            'price' => $this->price,
            'stock' => $this->stock,
            'is_active' => $this->is_active,
        ];
    }
}

