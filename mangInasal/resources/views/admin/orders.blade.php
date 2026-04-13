<!DOCTYPE html>
<html>
<head>
    <title>Manage Orders</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-green-700 text-white p-4">
        <div class="container mx-auto">
            <a href="/admin/dashboard" class="hover:underline">← Back to Dashboard</a>
        </div>
    </nav>
    <div class="container mx-auto p-8">
        <h1 class="text-2xl font-bold mb-6">Orders Management</h1>
        
        <div class="bg-white rounded shadow overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="p-3">Order #</th>
                        <th class="p-3">Customer</th>
                        <th class="p-3">Total</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $o)
                    <tr class="border-b">
                        <td class="p-3">{{ $o->order_number }}</td>
                        <td class="p-3">{{ $o->customer_name }}</td>
                        <td class="p-3">₱{{ number_format($o->total_amount, 2) }}</td>
                        <td class="p-3">
                            <form method="POST" action="/admin/orders/{{ $o->id }}">
                                @csrf @method('PUT')
                                <select name="status" onchange="this.form.submit()" class="border rounded p-1">
                                    <option value="pending" {{ $o->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="processing" {{ $o->status == 'processing' ? 'selected' : '' }}>Processing</option>
                                    <option value="completed" {{ $o->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="cancelled" {{ $o->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                            </form>
                        </td>
                        <td class="p-3">{{ $o->created_at->format('Y-m-d') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>