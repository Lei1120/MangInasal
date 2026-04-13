<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Order Receipt - Mang Inasal</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; padding: 20px; }
        .receipt { max-width: 500px; margin: 0 auto; background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .header { background: linear-gradient(135deg, #2d7a3a 0%, #1a4d23 100%); color: white; text-align: center; padding: 30px; }
        .header i { font-size: 60px; margin-bottom: 10px; }
        .content { padding: 30px; }
        .order-info { background: #f9f9f9; padding: 15px; border-radius: 10px; margin-bottom: 20px; }
        .order-info p { margin: 8px 0; }
        .items { margin: 20px 0; }
        .item { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #eee; }
        .total { font-size: 20px; font-weight: bold; text-align: right; margin: 20px 0; padding-top: 20px; border-top: 2px solid #FFC107; }
        .footer { text-align: center; padding: 20px; background: #f9f9f9; border-top: 1px solid #eee; }
        button { background: #2d7a3a; color: white; border: none; padding: 12px 24px; border-radius: 8px; font-size: 16px; cursor: pointer; margin: 5px; }
        button:hover { background: #1a4d23; }
        .print-btn { background: #FFC107; color: #333; }
        @media print { button { display: none; } body { background: white; padding: 0; } .receipt { box-shadow: none; } }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="header">
            <i class="fas fa-drumstick-bite"></i>
            <h1>Mang Inasal</h1>
            <p>Thank you for your order!</p>
        </div>
        
        <div class="content">
            <div class="order-info">
                <p><strong>Order #:</strong> {{ $order->order_number }}</p>
                <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($order->created_at)->format('Y-m-d h:i A') }}</p>
                <p><strong>Customer:</strong> {{ $order->customer_name }}</p>
                <p><strong>Status:</strong> <span style="color:#FFC107;">{{ ucfirst($order->status) }}</span></p>
            </div>
            
            <h3>Order Items:</h3>
            <div class="items">
                @foreach($order->items as $item)
                <div class="item">
                    <span>{{ $item->product_name ?? 'Product' }} x {{ $item->quantity }}</span>
                    <span>₱{{ number_format($item->price * $item->quantity, 2) }}</span>
                </div>
                @endforeach
            </div>
            
            <div class="total">Total: ₱{{ number_format($order->total_amount, 2) }}</div>
        </div>
        
        <div class="footer">
            <p><i class="fas fa-bell"></i> Please wait for your order to be prepared</p>
            <button onclick="window.print()" class="print-btn"><i class="fas fa-print"></i> Print Receipt</button>
            <button onclick="window.location.href='/kiosk'"><i class="fas fa-plus-circle"></i> New Order</button>
        </div>
    </div>
    
    <script>
        // Clear cart when receipt page loads
        fetch('/kiosk/cart/clear', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
        });
    </script>
</body>
</html>