<?php

namespace Src\Controller;

use Src\DAO\OrderDAO;

class OrderController
{
    public function __construct(private OrderDAO $dao) {}

    public function getOrderPaymentMethods($id)
    {
        return $this->dao->getOrderPaymentMethods($id);
    }

    public function getOrderProducts($id)
    {
        echo $this->dao->getOrderProducts($id);
    }

    public function filterAndSortData(array $data, string $searchTerm, string $sortBy, string $sortOrder): array
{
    // Filter data based on search term
    if (!empty($searchTerm)) {
        $data = array_filter(
            $data,
            fn($item) =>
                stripos((string)$item['id'], $searchTerm) !== false ||
                stripos((string)$item['userName'], $searchTerm) !== false ||
                stripos((string)$item['total'], $searchTerm) !== false ||
                stripos((string)$item['status'], $searchTerm) !== false
        );
    }

    // Sort data based on sortBy and sortOrder
    usort($data, function ($a, $b) use ($sortBy, $sortOrder) {
        $valA = (is_array($a) && array_key_exists($sortBy, $a)) ? $a[$sortBy] : null;
        $valB = (is_array($b) && array_key_exists($sortBy, $b)) ? $b[$sortBy] : null;

        if ($valA === null && $valB === null) return 0;
        if ($valA === null) return 1;
        if ($valB === null) return -1;

        if ($sortOrder === 'asc') {
            return $valA <=> $valB;
        } else {
            return $valB <=> $valA;
        }
    });

    return array_values($data);
}


    public function get_validation_errors(array $data, string $criteria): array
    {
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        }

        return $errors;
    }
}
