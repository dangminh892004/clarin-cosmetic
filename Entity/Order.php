<?php

namespace Src\Entity;

use DateTime;
use JsonSerializable;

class Order implements JsonSerializable {
    private int $id;
    private int $user_id;
    private string $total;
    private string $status;
    private DateTime $create_at;
    private string $shipping_address;


    public function __construct(
        int $id,
        int $user_id,
        string $total,
        string $status,
        DateTime $create_at,
        string $shipping_address
    ) {
        $this->id = $id;
        $this->user_id = $user_id;
        $this->total = $total;
        $this->status = $status;
        $this->create_at = $create_at;
        $this->shipping_address = $shipping_address;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getUserId(): int
    {
        return $this->user_id;
    }

    public function setUserId(int $userId): void
    {
        $this->user_id = $userId;
    }

    public function getTotal(): string
    {
        return $this->total;
    }

    public function setTotal(string $total): void
    {
        $this->total = $total;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }

    public function getCreateAt(): DateTime
    {
        return $this->create_at;
    }

    public function setCreateAt(DateTime $createAt): void
    {
        $this->create_at = $createAt;
    }

    public function getShippingAddress(): string
    {
        return $this->shipping_address;
    }

    public function setShippingAddress(string $shippingAddress): void
    {
        $this->shipping_address = $shippingAddress;
    }

    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'total' => $this->total,
            'status' => $this->status,
            'create_at' => $this->create_at->format('Y-m-d H:i:s'),
            'shipping_address' => $this->shipping_address
        ];
    }
}