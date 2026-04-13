<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Mang Inasal</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-green-700 text-white p-4">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">Mang Inasal Admin Dashboard</h1>
            <div class="space-x-4">
                <a href="/admin/products" class="hover:text-yellow-300">Products</a>
                <a href="/admin/orders" class="hover:text-yellow-300">Orders</a>
                <a href="/admin/users" class="hover:text-yellow-300">Users</a>
                <a href="/logout" class="hover:text-yellow-300" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                <form id="logout-form" action="/logout" method="POST" class="hidden">@csrf</form>
            </div>
        </div>
    </nav>
    
    <div class="container mx-auto p-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <div class="text-3xl font-bold text-green-600">{{ $stats['products'] }}</div>
                <div class="text-gray-600">Products</div>
            </div>
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <div class="text-3xl font-bold text-green-600">{{ $stats['orders'] }}</div>
                <div class="text-gray-600">Orders</div>
            </div>
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <div class="text-3xl font-bold text-green-600">{{ $stats['users'] }}</div>
                <div class="text-gray-600">Users</div>
            </div>
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <div class="text-3xl font-bold text-green-600">₱{{ number_format($stats['revenue'], 2) }}</div>
                <div class="text-gray-600">Revenue</div>
            </div>
        </div>
    </div>
</body>
</html>