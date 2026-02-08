<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Kopi',
                'description' => 'Berbagai jenis kopi pilihan',
                'is_active' => true,
            ],
            [
                'name' => 'Non-Kopi',
                'description' => 'Minuman selain kopi (teh, susu, coklat)',
                'is_active' => true,
            ],
            [
                'name' => 'Makanan Berat',
                'description' => 'Menu utama dan makanan berat',
                'is_active' => true,
            ],
            [
                'name' => 'Snack',
                'description' => 'Makanan ringan dan cemilan',
                'is_active' => true,
            ],
            [
                'name' => 'Dessert',
                'description' => 'Kue dan makanan penutup',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
