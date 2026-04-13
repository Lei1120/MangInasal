<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $products = [
            [
                'name' => 'Chicken Inasal (Pecho)',
                'description' => 'Grilled chicken thigh with annatto oil, served with rice',
                'price' => 125.00,
                'category' => 'Chicken',
                'icon' => 'fa-drumstick-bite',
                'image' => 'products/chicken-inasal.jpg',
                'is_bestseller' => true
            ],
            [
                'name' => 'Pork BBQ',
                'description' => 'Grilled pork skewers with special marinade',
                'price' => 95.00,
                'category' => 'Pork',
                'icon' => 'fa-utensils',
                'image' => 'products/pork-bbq.jpg',
                'is_bestseller' => false
            ],
            [
                'name' => 'Palabok',
                'description' => 'Noodles with shrimp sauce, egg, and pork cracklings',
                'price' => 85.00,
                'category' => 'Pasta',
                'icon' => 'fa-egg',
                'image' => 'products/palabok.jpg',
                'is_bestseller' => false
            ]
        ];
        
        foreach ($products as $product) {
            Product::create($product);
        }
    }
}