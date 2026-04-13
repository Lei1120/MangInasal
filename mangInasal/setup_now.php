<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

try {
    // Create admin user
    DB::table('users')->insert([
        'name' => 'Administrator',
        'email' => 'admin@admin.com',
        'password' => Hash::make('admin123'),
        'role' => 'admin',
        'is_active' => 1,
        'created_at' => now(),
        'updated_at' => now()
    ]);
    echo "✅ Admin user created\n";
    
    // Create kiosk user
    DB::table('users')->insert([
        'name' => 'Kiosk Staff',
        'email' => 'kiosk@kiosk.com',
        'password' => Hash::make('kiosk123'),
        'role' => 'kiosk',
        'is_active' => 1,
        'created_at' => now(),
        'updated_at' => now()
    ]);
    echo "✅ Kiosk user created\n";
    
    // Add products
    $products = [
        ['Chicken Inasal (Pecho)', 'Grilled chicken breast', 115],
        ['Chicken Inasal (Paa)', 'Juicy chicken thigh', 115],
        ['Pork BBQ Skewers', '2 skewers of pork barbecue', 99],
        ['Sizzling Pork Sisig', 'Crispy sisig with egg', 159],
        ['Garlic Rice', 'Toasted garlic rice', 45],
        ['Halo-Halo', 'Special halo-halo', 89],
    ];
    
    foreach ($products as $p) {
        DB::table('products')->insert([
            'name' => $p[0],
            'description' => $p[1],
            'price' => $p[2],
            'stock' => 100,
            'is_available' => 1,
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }
    echo "✅ " . count($products) . " products added\n";
    
    echo "\n========== SETUP COMPLETE! ==========\n";
    echo "Admin: admin@admin.com / admin123\n";
    echo "Kiosk: kiosk@kiosk.com / kiosk123\n";
    echo "\nStart server: php artisan serve\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}