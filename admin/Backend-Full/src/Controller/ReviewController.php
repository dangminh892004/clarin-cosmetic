<?php

namespace Src\Controller;

use Src\DAO\ReviewDAO;
use Src\Utils\JwtVerify;

class ReviewController
{
    public function __construct(private ReviewDAO $dao) {}

    public function getAll()
    {
        echo $this->dao->getAll();
    }

    public function getRatingOfAllProducts() {
        echo $this->dao->getRatingOfAllProducts();
    }

    public function getRatingOfOneProduct(int $product_id) {
        echo $this->dao->getRatingOfOneProduct($product_id);
    }

    private function get_validation_errors(array $data): array
    {
        $errors = [];

        

        return $errors;
    }
}
