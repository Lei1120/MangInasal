<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$updated = DB::table('products')->where('name', 'Bundle Meal')->update(['price' => 799]);

if ($updated) {
    echo "✅ Bundle Meal price updated to ₱799!\n";
} else {
    echo "❌ Product 'Bundle Meal' not found!\n";
}

// Show the updated product
$product = DB::table('products')->where('name', 'Bundle Meal')->first();
if ($product) {
    echo "\n📋 Product: {$product->name}\n";
    echo "   New Price: ₱{$product->price}\n";
}