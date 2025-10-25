<?php

namespace Tests\Feature;
use Tests\TestCase;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_get_products() {
        Product::factory()->count(10)->create();
        $response = $this->get('/products');
        $response->assertStatus(200);
    }
}
