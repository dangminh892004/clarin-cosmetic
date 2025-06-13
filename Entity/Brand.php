<?php

namespace Src\Entity;

require_once dirname(__DIR__) . "/Entity/BrandCategory.php";

class Brand extends BrandCategory
{
    public function __construct(
        int $id = 0,
        string $name = "",
        bool $status = true
    ) {
        parent::__construct($id, $name, $status);
    }
}
