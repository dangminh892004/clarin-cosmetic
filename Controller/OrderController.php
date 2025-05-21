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

    public function getOrderPaymentMethods($id) {
        echo $this->dao->getOrderPaymentMethods($id);
    }

    public function getOrderProducts($id)
    {
        echo $this->dao->getOrderProducts($id);
    }

    private function get_validation_errors(array $data, string $criteria): array
    {
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        }

        return $errors;
    }
}
