<?php

namespace Tests\Feature;


use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CalculatePriceTest extends TestCase
{
    use RefreshDatabase;

    public function test_calculate_endpoint()
    {
        $response = $this->postJson('/api/calculate', [
            'base_price'   => 100,
            'weight'       => 60,
            'state'        => 'SP',
            'customer_type'=> 'premium',
            'quantity'     => 20,
        ]);

        $response->assertStatus(200)
                 ->assertJson(['final_price' => 128.94]);
    }
}
