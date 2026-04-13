<!DOCTYPE html>
<html>
<head>
    <title>Manage Products</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-green-700 text-white p-4">
        <div class="container mx-auto">
            <a href="/admin/dashboard" class="hover:underline">← Back to Dashboard</a>
        </div>
    </nav>
    <div class="container mx-auto p-8">
        <div class="flex justify-between mb-6">
            <h1 class="text-2xl font-bold">Products Management</h1>
            <button onclick="showAddForm()" class="bg-green-600 text-white px-4 py-2 rounded">+ Add Product</button>
        </div>
        
        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
        @endif
        
        <div class="bg-white rounded shadow overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="p-3">ID</th>
                        <th class="p-3">Name</th>
                        <th class="p-3">Price</th>
                        <th class="p-3">Stock</th>
                        <th class="p-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $p)
                    <tr class="border-b">
                        <td class="p-3">{{ $p->id }}</td>
                        <td class="p-3">{{ $p->name }}</td>
                        <td class="p-3">₱{{ number_format($p->price, 2) }}</td>
                        <td class="p-3">{{ $p->stock }}</td>
                        <td class="p-3">
                            <button onclick="editProduct({{ $p->id }}, '{{ $p->name }}', {{ $p->price }}, {{ $p->stock }})" class="bg-blue-500 text-white px-2 py-1 rounded">Edit</button>
                            <form method="POST" action="/admin/products/{{ $p->id }}" class="inline" onsubmit="return confirm('Delete?')">
                                @csrf @method('DELETE')
                                <button class="bg-red-500 text-white px-2 py-1 rounded">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    
    <script>
        function showAddForm() {
            let html = `<div id="modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                <div class="bg-white p-6 rounded w-96">
                    <h3 class="text-xl mb-4">Add Product</h3>
                    <form method="POST" action="/admin/products">
                        @csrf
                        <input type="text" name="name" placeholder="Name" class="w-full p-2 border rounded mb-3" required>
                        <textarea name="description" placeholder="Description" class="w-full p-2 border rounded mb-3"></textarea>
                        <input type="number" step="0.01" name="price" placeholder="Price" class="w-full p-2 border rounded mb-3" required>
                        <input type="number" name="stock" placeholder="Stock" class="w-full p-2 border rounded mb-3">
                        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded w-full">Save</button>
                        <button type="button" onclick="closeModal()" class="bg-gray-400 text-white px-4 py-2 rounded w-full mt-2">Cancel</button>
                    </form>
                </div>
            </div>`;
            document.body.insertAdjacentHTML('beforeend', html);
        }
        
        function editProduct(id, name, price, stock) {
            let html = `<div id="modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                <div class="bg-white p-6 rounded w-96">
                    <h3 class="text-xl mb-4">Edit Product</h3>
                    <form method="POST" action="/admin/products/${id}">
                        @csrf @method('PUT')
                        <input type="text" name="name" value="${name}" class="w-full p-2 border rounded mb-3" required>
                        <input type="number" step="0.01" name="price" value="${price}" class="w-full p-2 border rounded mb-3" required>
                        <input type="number" name="stock" value="${stock}" class="w-full p-2 border rounded mb-3">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded w-full">Update</button>
                        <button type="button" onclick="closeModal()" class="bg-gray-400 text-white px-4 py-2 rounded w-full mt-2">Cancel</button>
                    </form>
                </div>
            </div>`;
            document.body.insertAdjacentHTML('beforeend', html);
        }
        
        function closeModal() { document.getElementById('modal')?.remove(); }
    </script>
</body>
</html>