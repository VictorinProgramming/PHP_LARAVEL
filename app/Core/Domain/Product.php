<?php

namespace App\Core\Domain;

class Product
{
    public function __construct(
        public float $basePrice,
        public float $weight,
        public string $state,
        public string $customerType,
        public int $quantity
    ) {}
}
