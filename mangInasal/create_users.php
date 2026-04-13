<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

try {
    // Create admin user
    $adminExists = DB::table('users')->where('email', 'admin@admin.com')->exists();
    
    if (!$adminExists) {
        DB::table('users')->insert([
            'name' => 'Admin User',
            'email' => 'admin@admin.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'is_active' => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);
        echo "✅ Admin user created!\n";
    } else {
        echo "✅ Admin user already exists!\n";
    }

    // Create kiosk user
    $kioskExists = DB::table('users')->where('email', 'kiosk@kiosk.com')->exists();
    
    if (!$kioskExists) {
        DB::table('users')->insert([
            'name' => 'Kiosk Staff',
            'email' => 'kiosk@kiosk.com',
            'password' => Hash::make('kiosk123'),
            'role' => 'kiosk',
            'is_active' => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);
        echo "✅ Kiosk user created!\n";
    } else {
        echo "✅ Kiosk user already exists!\n";
    }

    // Show all users
    $users = DB::table('users')->get();
    echo "\n📋 Current users:\n";
    foreach ($users as $user) {
        echo "   - " . $user->name . " (" . $user->email . ") - Role: " . $user->role . "\n";
    }

    echo "\n🔐 Login Credentials:\n";
    echo "   Admin: admin@admin.com / admin123\n";
    echo "   Kiosk: kiosk@kiosk.com / kiosk123\n";

} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}