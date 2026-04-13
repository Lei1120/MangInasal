<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Checkout - Mang Inasal</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; }
        .card { background: white; border-radius: 16px; padding: 30px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); margin-bottom: 20px; }
        h1 { color: #2d7a3a; margin-bottom: 20px; }
        h2 { color: #333; margin-bottom: 15px; font-size: 18px; }
        .cart-item { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #eee; }
        .total { font-size: 24px; font-weight: bold; text-align: right; margin: 20px 0; padding-top: 20px; border-top: 2px solid #FFC107; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #333; }
        input, select { width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 16px; }
        button { background: #2d7a3a; color: white; border: none; padding: 15px; border-radius: 8px; font-size: 18px; font-weight: bold; cursor: pointer; width: 100%; }
        button:hover { background: #1a4d23; }
        .back-btn { background: #666; margin-top: 10px; }
        .back-btn:hover { background: #444; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h1><i class="fas fa-receipt"></i> Checkout</h1>
            
            <h2>Order Summary</h2>
            @foreach($cart as $item)
            <div class="cart-item">
                <span>{{ $item['name'] }} x {{ $item['quantity'] }}</span>
                <span>₱{{ number_format($item['price'] * $item['quantity'], 2) }}</span>
            </div>
            @endforeach
            
            <div class="total">Total: ₱{{ number_format($total, 2) }}</div>
            
            <form method="POST" action="/kiosk/checkout">
                @csrf
                <label><i class="fas fa-user"></i> Customer Name</label>
                <input type="text" name="customer_name" placeholder="Enter your name" required>
                
                <label><i class="fas fa-utensils"></i> Dining Type</label>
                <select name="dining_type" required>
                    <option value="dine-in">Dine In</option>
                    <option value="takeout">Take Out</option>
                </select>
                
                <button type="submit"><i class="fas fa-check-circle"></i> Place Order</button>
            </form>
            
            <button class="back-btn" onclick="window.location.href='/kiosk'"><i class="fas fa-arrow-left"></i> Back to Menu</button>
        </div>
    </div>
</body>
</html>