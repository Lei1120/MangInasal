<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

echo "=== MANG INASAL SETUP ===\n\n";

try {
    // Drop all tables
    echo "Dropping existing tables...\n";
    Schema::disableForeignKeyConstraints();
    DB::statement("DROP TABLE IF EXISTS order_items");
    DB::statement("DROP TABLE IF EXISTS orders");
    DB::statement("DROP TABLE IF EXISTS products");
    DB::statement("DROP TABLE IF EXISTS users");
    Schema::enableForeignKeyConstraints();
    
    // Create users table
    echo "Creating users table...\n";
    Schema::create('users', function($table) {
        $table->id();
        $table->string('name');
        $table->string('email')->unique();
        $table->string('password');
        $table->enum('role', ['admin', 'kiosk'])->default('kiosk');
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
    
    // Create products table
    echo "Creating products table...\n";
    Schema::create('products', function($table) {
        $table->id();
        $table->string('name');
        $table->text('description')->nullable();
        $table->decimal('price', 10, 2);
        $table->integer('stock')->default(0);
        $table->boolean('is_available')->default(true);
        $table->timestamps();
    });
    
    // Create orders table
    echo "Creating orders table...\n";
    Schema::create('orders', function($table) {
        $table->id();
        $table->string('order_number')->unique();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->string('customer_name');
        $table->decimal('total_amount', 10, 2);
        $table->enum('status', ['pending', 'processing', 'completed', 'cancelled'])->default('pending');
        $table->timestamps();
    });
    
    // Create order_items table
    echo "Creating order_items table...\n";
    Schema::create('order_items', function($table) {
        $table->id();
        $table->foreignId('order_id')->constrained()->onDelete('cascade');
        $table->foreignId('product_id')->constrained();
        $table->integer('quantity');
        $table->decimal('price', 10, 2);
        $table->timestamps();
    });
    
    // Insert admin user
    echo "Inserting admin user...\n";
    DB::table('users')->insert([
        'name' => 'Administrator',
        'email' => 'admin@admin.com',
        'password' => Hash::make('admin123'),
        'role' => 'admin',
        'is_active' => true,
        'created_at' => now(),
        'updated_at' => now()
    ]);
    
    // Insert kiosk user
    DB::table('users')->insert([
        'name' => 'Kiosk Staff',
        'email' => 'kiosk@kiosk.com',
        'password' => Hash::make('kiosk123'),
        'role' => 'kiosk',
        'is_active' => true,
        'created_at' => now(),
        'updated_at' => now()
    ]);
    
    // Insert products
    echo "Inserting products...\n";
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
            'is_available' => true,
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }
    
    echo "\n✅ SETUP COMPLETE!\n";
    echo "Admin: admin@admin.com / admin123\n";
    echo "Kiosk: kiosk@kiosk.com / kiosk123\n";
    echo "Products added: " . count($products) . "\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}