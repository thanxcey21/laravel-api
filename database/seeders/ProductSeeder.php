<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder {
    public function run() {
        Product::factory()->count(1000)->create(); // default 1000, ubah saat butuh
    }
}
