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
}