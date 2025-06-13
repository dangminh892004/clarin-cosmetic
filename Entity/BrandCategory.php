<?php

namespace Src\Entity;

use JsonSerializable;
use Src\Entity\Product;

abstract class BrandCategory implements JsonSerializable
{
    private int $id;
    private string $name;
    private bool $status = true; // Trạng thái (có thể dùng để ẩn đối tượng mà không xóa)

    /**
     * @var Product[]
     */
    private array $products;

    /**
     * @param int $id
     * @param string $name
     * @param bool $status
     */
    public function __construct(
        int $id,
        string $name,
        bool $status = true
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->status = $status;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getStatus(): bool
    {
        return $this->status;
    }

    public function setStatus(bool $status): void
    {
        $this->status = $status;
    }

    /**
     * @var Product[]
     */
    public function getProducts(): array
    {
        return $this->products;
    }

    /**
     * @param Product[] $products
     */
    public function setProducts(array $products): void
    {
        $this->products = $products;
    }

    // Add product to the brand/category
    public function addProduct(Product $product): void
    {
        $this->products[] = $product;
    }

    // Serialization (không trả về products để tránh circular reference)
    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'status' => $this->status
        ];
    }

    // Method riêng để lấy thông tin products (khi cần)
    public function getProductsSummary(): array
    {
        return array_map(
            fn(Product $p) => ['id' => $p->getId(), 'name' => $p->getName()],
            $this->products
        );
    }
}
