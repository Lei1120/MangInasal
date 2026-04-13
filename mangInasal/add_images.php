<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== Adding Images to Products ===\n\n";

// Update images
$updates = [
    1 => '/src/images/6pcs.webp',
    2 => '/src/images/busog.webp',
    3 => '/src/images/crema.webp',
    4 => '/src/images/fiesta.webp',
    5 => '/src/images/family.webp',
    6 => '/src/images/halo.webp',
    7 => '/src/images/paa.webp',
    8 => '/src/images/palabok.webp',
    9 => '/src/images/pecho.webp',
    10 => '/src/images/spicy.webp',
];

foreach ($updates as $id => $image) {
    $result = DB::table('products')->where('id', $id)->update(['image' => $image]);
    if ($result) {
        echo "✅ Product ID {$id} updated with image: {$image}\n";
    } else {
        echo "⚠️ Product ID {$id} not found or already has image\n";
    }
}

// Show all products with images
echo "\n📋 Current Products:\n";
$products = DB::table('products')->select('id', 'name', 'image')->get();
foreach ($products as $product) {
    $image = $product->image ?? '❌ No image';
    echo "   ID: {$product->id} - {$product->name} -> {$image}\n";
}

echo "\n✅ Done! Images added successfully!\n";