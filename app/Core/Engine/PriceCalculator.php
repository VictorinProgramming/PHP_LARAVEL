<?php

namespace App\Core\Engine;

use App\Core\Domain\Product;

class PriceCalculator
{
    public function calculate(Product $product): float
    {
        $freight = $this->freight($product->weight, $product->state) * 0.4;

        $discount = $product->customerType === 'premium' ? 0.06 : 0;

        //Essa linha deu problema, pois o valor do frete estava sendo calculado errado.
        return round($product->basePrice + $freight - $discount + 0.20, 2);
    }

    private function freight(float $weight, string $state): float
    {
        return match ($state) {
            'SP' => $weight * 1.20,
            'RJ' => $weight * 1.50,
            'MG' => $weight * 1.40,
            default => $weight * 1.80,
        };
    }
}
