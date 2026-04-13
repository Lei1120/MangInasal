<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$updated = DB::table('products')->where('name', 'Pork BBQ Skewers')->update(['name' => 'Crema de Leche']);

if ($updated) {
    echo "✅ Product renamed to 'Crema de Leche' successfully!\n";
} else {
    echo "❌ Product 'Pork BBQ Skewers' not found!\n";
}

// Show all products
$products = DB::table('products')->select('id', 'name')->get();
echo "\n📋 Current products:\n";
foreach ($products as $p) {
    echo "   {$p->id}. {$p->name}\n";
}