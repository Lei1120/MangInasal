<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$updated = DB::table('categories')->where('name', 'Uncategorized')->update(['name' => 'Best Seller']);

if ($updated) {
    echo "✅ Category 'Uncategorized' renamed to 'Best Seller'!\n";
} else {
    echo "❌ Category 'Uncategorized' not found!\n";
}

// Show all categories
$categories = DB::table('categories')->get();
echo "\n📋 Current Categories:\n";
foreach ($categories as $cat) {
    echo "   - {$cat->name}\n";
}