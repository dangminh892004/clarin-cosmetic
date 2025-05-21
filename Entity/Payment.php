<?php

namespace Src\Entity;

use DateTime;
use JsonSerializable;

class Payment implements JsonSerializable
{
    private int $id;
    private int $order_id;
    private string $payment_method;
    private string $status;
    private DateTime $create_at;

    public function __construct(
        int $id,
        int $order_id,
        string $payment_method,
        string $status,
        DateTime $create_at
    ) {
        $this->id = $id;
        $this->order_id = $order_id;
        $this->payment_method = $payment_method;
        $this->status = $status;
        $this->create_at = $create_at;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getOrderId(): int
    {
        return $this->order_id;
    }

    public function setOrderId(int $orderId): void
    {
        $this->order_id = $orderId;
    }

    public function getPaymentMethod(): string
    {
        return $this->payment_method;
    }

    public function setPaymentMethod(string $payment_method): void
    {
        $this->payment_method = $payment_method;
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

    public function setCreateAt(DateTime $create_at): void
    {
        $this->create_at = $create_at;
    }

    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'order_id' => $this->order_id,
            'payment_method' => $this->payment_method,
            'status' => $this->status,
            'create_at' => $this->create_at->format('Y-m-d H:i:s')
        ];
    }
}
