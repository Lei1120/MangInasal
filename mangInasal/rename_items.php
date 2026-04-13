<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== RENAMING ITEMS ===\n\n";

// Rename category
DB::table('categories')->where('name', 'Uncategorized')->update(['name' => 'Bundle Meal']);
echo "✅ Category 'Uncategorized' renamed to 'Bundle Meal'\n";

// Rename products
DB::table('products')->where('name', 'Sizzling Pork Sisig')->update(['name' => 'Solo Fiesta']);
echo "✅ Product 'Sizzling Pork Sisig' renamed to 'Solo Fiesta'\n";

DB::table('products')->where('name', 'Garlic Rice')->update(['name' => 'Bundle Meal']);
echo "✅ Product 'Garlic Rice' renamed to 'Bundle Meal'\n";

// Show results
echo "\n📋 ALL CATEGORIES:\n";
$categories = DB::table('categories')->get();
foreach ($categories as $cat) {
    echo "   - {$cat->name}\n";
}

echo "\n📋 ALL PRODUCTS:\n";
$products = DB::table('products')->select('id', 'name')->get();
foreach ($products as $p) {
    echo "   {$p->id}. {$p->name}\n";
}

echo "\n✅ All renaming completed!\n";
