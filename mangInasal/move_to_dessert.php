<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

// Get Desserts category ID
$dessertId = DB::table('categories')->where('name', 'Desserts')->value('id');

if (!$dessertId) {
    echo "❌ Desserts category not found!\n";
    exit;
}

echo "Desserts category ID: {$dessertId}\n";

// Update Crema de Leche
$updated = DB::table('products')->where('name', 'Crema de Leche')->update(['category_id' => $dessertId]);

if ($updated) {
    echo "✅ Crema de Leche moved to Desserts category!\n";
} else {
    echo "❌ Product 'Crema de Leche' not found!\n";
}

// Show all products with their categories
$products = DB::table('products')
    ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
    ->select('products.name', 'categories.name as category')
    ->get();

echo "\n📋 Products by Category:\n";
foreach ($products as $p) {
    echo "   {$p->name} -> " . ($p->category ?? 'No Category') . "\n";
}