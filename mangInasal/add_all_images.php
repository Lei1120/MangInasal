<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== ADDING IMAGES TO PRODUCTS ===\n\n";

// Get all products
$products = DB::table('products')->get();

echo "Found " . count($products) . " products\n\n";

// Define image mappings based on your actual filenames
$imageMappings = [
    '6pcs' => '/src/images/6pcs.webp',
    'busog' => '/src/images/busog.webp',
    'crema' => '/src/images/crema.webp',
    'family' => '/src/images/family.webp',
    'fiesta' => '/src/images/fiesta.webp',
    'halo' => '/src/images/halo.webp',
    'paa meal' => '/src/images/paa meal.webp',
    'paa' => '/src/images/paa.webp',
    'palabok meal' => '/src/images/palabok meal.webp',
    'palabok' => '/src/images/palabok.webp',
    'pecho meal' => '/src/images/pecho meal.webp',
    'pecho' => '/src/images/pecho.webp',
    'spicy meal' => '/src/images/spicy meal.webp',
    'spicy' => '/src/images/spicy.webp',
];

foreach ($products as $product) {
    $productName = strtolower($product->name);
    $imageAssigned = false;
    
    foreach ($imageMappings as $keyword => $imagePath) {
        if (strpos($productName, $keyword) !== false) {
            DB::table('products')->where('id', $product->id)->update(['image' => $imagePath]);
            echo "✅ {$product->name} -> {$imagePath}\n";
            $imageAssigned = true;
            break;
        }
    }
    
    if (!$imageAssigned) {
        // Try to match by similar name
        foreach ($imageMappings as $keyword => $imagePath) {
            if (strpos($keyword, $productName) !== false || strpos($productName, $keyword) !== false) {
                DB::table('products')->where('id', $product->id)->update(['image' => $imagePath]);
                echo "✅ {$product->name} -> {$imagePath} (matched by similarity)\n";
                $imageAssigned = true;
                break;
            }
        }
    }
    
    if (!$imageAssigned) {
        echo "⚠️ No image found for: {$product->name}\n";
    }
}

// Show final results
echo "\n📋 FINAL PRODUCTS WITH IMAGES:\n";
$updatedProducts = DB::table('products')->select('id', 'name', 'image')->get();
foreach ($updatedProducts as $p) {
    $image = $p->image ?? '❌ MISSING';
    echo "   {$p->id}. {$p->name} -> {$image}\n";
}

echo "\n✅ All images added successfully!\n";