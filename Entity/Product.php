<?php

namespace Src\Entity;

use DateTime;
use JsonSerializable;

class Product implements JsonSerializable
{
    private int $id;
    private string $name;
    private int $category_id;
    private int $brand_id;
    private float $price;
    private int $stock_quantity;
    private string $description;
    private string $image_url;
    private int $sold;
    private int $status;
    private DateTime $create_at;
    private DateTime $update_at;

    /**
     * @param int $id
     * @param string $name
     * @param int $category_id
     * @param int $brand_id
     * @param float $price
     * @param int $stock_quantity
     * @param string $description
     * @param string $image_url
     * @param int $sold
     * @param int $status
     * @param DateTime $create_at
     * @param DateTime $update_at
     */
    public function __construct(
        int $id,
        string $name,
        int $category_id,
        int $brand_id,
        float $price,
        int $stock_quantity,
        string $description,
        string $image_url,
        int $sold,
        int $status,
        DateTime $create_at,
        DateTime $update_at
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->category_id = $category_id;
        $this->brand_id = $brand_id;
        $this->price = $price;
        $this->stock_quantity = $stock_quantity;
        $this->description = $description;
        $this->image_url = $image_url;
        $this->sold = $sold;
        $this->status = $status;
        $this->create_at = $create_at;
        $this->update_at = $update_at;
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

    public function getCategoryId(): string
    {
        return $this->category_id;
    }

    public function setCategoryId(int $category_id): void
    {
        $this->category_id = $category_id;
    }

    public function getBrandId(): string
    {
        return $this->brand_id;
    }

    public function setBrandId(int $brand_id): void
    {
        $this->brand_id = $brand_id;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function setPrice(float $price): void
    {
        $this->price = $price;
    }

    public function getStockQuantity(): int
    {
        return $this->stock_quantity;
    }

    public function setStockQuantity(int $stock_quantity): void
    {
        $this->stock_quantity = $stock_quantity;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    public function getImageUrl(): string
    {
        return $this->image_url;
    }

    public function setImageUrl(string $image): void
    {
        $this->image_url = $image;
    }

    public function getSold(): int
    {
        return $this->sold;
    }

    public function setSold(int $sold): void
    {
        $this->sold = $sold;
    }

    public function getStatus(): int
    {
        return $this->status;
    }

    public function setStatus(int $status): void
    {
        $this->status = $status;
    }

    public function getCreateAt(): DateTime
    {
        return $this->create_at;
    }

    public function setCreateAt(DateTime $create_at): void
    {
        $this->create_at = $create_at;
    }

    public function getUpdateAt(): DateTime
    {
        return $this->update_at;
    }

    public function setUpdatedAt(DateTime $update_at): void
    {
        $this->update_at = $update_at;
    }

    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'category_id' => $this->category_id,
            'brand_id' => $this->brand_id,
            'price' => $this->price,
            'stock_quantity' => $this->stock_quantity,
            'description' => $this->description,
            'image_url' => $this->image_url,
            'sold' => $this->sold,
            'status' => $this->status,
            'create_at' => $this->create_at->format('Y-m-d H:i:s'),
            'update_at' => $this->update_at->format('Y-m-d H:i:s'),
        ];
    }
}
