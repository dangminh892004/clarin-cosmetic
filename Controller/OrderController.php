<?php

namespace Src\Controller;

use Src\DAO\OrderDAO;

class OrderController
{
    public function __construct(private OrderDAO $dao) {}

    public function getAll()
    {
        echo $this->dao->getAll();
    }

    public function getById($id)
    {
        echo $this->dao->getById($id);
    }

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
                stripos($item['id'], $searchTerm) !== false ||
                    stripos($item['userName'], $searchTerm) !== false ||
                    stripos($item['total'], $searchTerm) !== false ||
                    stripos($item['status'], $searchTerm) !== false
            );
        }

        // Sort data based on sortBy and sortOrder
        usort($data, function ($a, $b) use ($sortBy, $sortOrder) {
            if ($sortOrder === 'asc') {
                return $a[$sortBy] <=> $b[$sortBy];
            } else {
                return $b[$sortBy] <=> $a[$sortBy];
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
