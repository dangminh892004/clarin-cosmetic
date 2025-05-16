<?php

namespace Src\Controller;

use Src\DAO\BrandDAO;
use Src\Utils\JwtVerify;

class BrandController
{
    public function __construct(private BrandDAO $dao) {}

    public function getAll()
    {
        echo $this->dao->getAll();
    }

    public function getAllActive()
    {
        echo $this->dao->getAllActive();
    }
}
