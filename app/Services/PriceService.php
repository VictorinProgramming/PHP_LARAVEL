<?php

namespace App\Services;

use App\Core\Domain\Product;
use App\Core\Engine\PriceCalculator;
use App\Models\ProductModel;

class PriceService
{
    public function calculate(array $data): float
    {
        $model = ProductModel::create($data);

        return (new PriceCalculator())->calculate(
            new Product(
                $model->base_price,
                $model->weight,
                $model->state,
                $model->customer_type,
                $model->quantity
            )
        );
    }
}

