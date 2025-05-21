<?php

namespace Src\Entity;

use JsonSerializable;

class Review implements JsonSerializable
{
    private int $id;
    private int $user_id;
    private int $product_id;
    private string $review;
    private int $rating;
    private string $created_at;

    public function __construct(
        int $id,
        int $user_id,
        int $product_id,
        string $review,
        int $rating,
        string $created_at
    ) {
        $this->id = $id;
        $this->user_id = $user_id;
        $this->product_id = $product_id;
        $this->review = $review;
        $this->rating = $rating;
        $this->created_at = $created_at;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getUserId(): int
    {
        return $this->user_id;
    }

    public function getProductId(): int
    {
        return $this->product_id;
    }

    public function getReview(): string
    {
        return $this->review;
    }

    public function getRating(): int
    {
        return $this->rating;
    }

    public function getCreatedAt(): string
    {
        return $this->created_at;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setUserId(int $user_id): void
    {
        $this->user_id = $user_id;
    }

    public function setProductId(int $product_id): void
    {
        $this->product_id = $product_id;
    }

    public function setReview(string $review): void
    {
        $this->review = $review;
    }

    public function setRating(int $rating): void
    {
        $this->rating = $rating;
    }

    public function setCreatedAt(string $created_at): void
    {
        $this->created_at = $created_at;
    }

    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'product_id' => $this->product_id,
            'review' => $this->review,
            'rating' => $this->rating,
            'created_at' => $this->created_at,
        ];
    }
}
