<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            // Kopi (category_id: 1)
            ['category_id' => 1, 'name' => 'Espresso', 'description' => 'Kopi espresso murni', 'price' => 18000, 'is_available' => true],
            ['category_id' => 1, 'name' => 'Americano', 'description' => 'Espresso dengan air panas', 'price' => 22000, 'is_available' => true],
            ['category_id' => 1, 'name' => 'Cappuccino', 'description' => 'Espresso dengan susu dan foam', 'price' => 28000, 'is_available' => true],
            ['category_id' => 1, 'name' => 'Latte', 'description' => 'Espresso dengan susu steamed', 'price' => 28000, 'is_available' => true],
            ['category_id' => 1, 'name' => 'Kopi Susu Gula Aren', 'description' => 'Signature kopi susu dengan gula aren', 'price' => 25000, 'is_available' => true],
            ['category_id' => 1, 'name' => 'Mocha', 'description' => 'Espresso dengan susu dan coklat', 'price' => 30000, 'is_available' => true],

            // Non-Kopi (category_id: 2)
            ['category_id' => 2, 'name' => 'Teh Tarik', 'description' => 'Teh susu khas Malaysia', 'price' => 18000, 'is_available' => true],
            ['category_id' => 2, 'name' => 'Matcha Latte', 'description' => 'Green tea latte', 'price' => 28000, 'is_available' => true],
            ['category_id' => 2, 'name' => 'Coklat Hangat', 'description' => 'Hot chocolate', 'price' => 25000, 'is_available' => true],
            ['category_id' => 2, 'name' => 'Lemon Tea', 'description' => 'Teh lemon segar', 'price' => 18000, 'is_available' => true],
            ['category_id' => 2, 'name' => 'Es Jeruk', 'description' => 'Jus jeruk segar', 'price' => 15000, 'is_available' => true],

            // Makanan Berat (category_id: 3)
            ['category_id' => 3, 'name' => 'Nasi Goreng', 'description' => 'Nasi goreng spesial dengan telur', 'price' => 35000, 'is_available' => true],
            ['category_id' => 3, 'name' => 'Mie Goreng', 'description' => 'Mie goreng dengan sayuran', 'price' => 32000, 'is_available' => true],
            ['category_id' => 3, 'name' => 'Indomie Telur', 'description' => 'Indomie goreng dengan telur ceplok', 'price' => 20000, 'is_available' => true],
            ['category_id' => 3, 'name' => 'Roti Bakar', 'description' => 'Roti bakar dengan berbagai topping', 'price' => 22000, 'is_available' => true],

            // Snack (category_id: 4)
            ['category_id' => 4, 'name' => 'French Fries', 'description' => 'Kentang goreng crispy', 'price' => 20000, 'is_available' => true],
            ['category_id' => 4, 'name' => 'Pisang Goreng', 'description' => 'Pisang goreng keju/coklat', 'price' => 18000, 'is_available' => true],
            ['category_id' => 4, 'name' => 'Dimsum', 'description' => 'Aneka dimsum (4 pcs)', 'price' => 25000, 'is_available' => true],
            ['category_id' => 4, 'name' => 'Cireng', 'description' => 'Cireng isi bumbu rujak', 'price' => 15000, 'is_available' => true],

            // Dessert (category_id: 5)
            ['category_id' => 5, 'name' => 'Brownies', 'description' => 'Brownies coklat premium', 'price' => 25000, 'is_available' => true],
            ['category_id' => 5, 'name' => 'Cheesecake', 'description' => 'New York cheesecake', 'price' => 30000, 'is_available' => true],
            ['category_id' => 5, 'name' => 'Croissant', 'description' => 'Butter croissant fresh baked', 'price' => 22000, 'is_available' => true],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
