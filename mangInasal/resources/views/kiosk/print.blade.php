<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Print Receipt - Mang Inasal</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            padding: 20px;
            width: 80mm;
            margin: 0 auto;
        }
        
        .receipt {
            text-align: center;
        }
        
        .header {
            border-bottom: 1px dashed #000;
            margin-bottom: 10px;
            padding-bottom: 10px;
        }
        
        .header h2 {
            font-size: 16px;
        }
        
        .queue {
            font-size: 24px;
            font-weight: bold;
            margin: 10px 0;
        }
        
        .divider {
            border-top: 1px dashed #000;
            margin: 10px 0;
        }
        
        .item {
            display: flex;
            justify-content: space-between;
            margin: 5px 0;
        }
        
        .total {
            font-weight: bold;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid #000;
        }
        
        .footer {
            margin-top: 20px;
            border-top: 1px dashed #000;
            padding-top: 10px;
        }
        
        @media print {
            body {
                padding: 0;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="header">
            <h2>MANG INASAL</h2>
            <p>Ihaw-Sarap!</p>
            <div class="queue">#{{ $order['queue_number'] }}</div>
            <p>Order: {{ $order['order_number'] }}</p>
        </div>
        
        <div class="divider"></div>
        
        <p>Customer: {{ $order['customer_name'] }}</p>
        <p>Type: {{ ucfirst($order['dining_type']) }}</p>
        <p>Date: {{ \Carbon\Carbon::parse($order['created_at'])->format('m/d/Y H:i') }}</p>
        
        <div class="divider"></div>
        
        @foreach($order['items'] as $item)
        <div class="item">
            <span>{{ $item['quantity'] }}x {{ $item['name'] }}</span>
            <span>₱{{ number_format($item['price'] * $item['quantity'], 2) }}</span>
        </div>
        @if(!empty($item['special_instructions']))
        <div class="item">
            <span><small>  {{ $item['special_instructions'] }}</small></span>
        </div>
        @endif
        @endforeach
        
        <div class="divider"></div>
        
        <div class="item total">
            <span>TOTAL:</span>
            <span>₱{{ number_format($order['total_amount'], 2) }}</span>
        </div>
        
        <div class="footer">
            <p>Thank you for ordering!</p>
            <p>Please wait for your order</p>
            <p>_________________________</p>
            <script>
                document.write(new Date().toLocaleString());
            </script>
        </div>
    </div>
    
    <script>
        window.onload = function() {
            window.print();
            setTimeout(function() {
                window.close();
            }, 1000);
        };
    </script>
</body>
</html>