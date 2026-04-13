<div class="order-header">
    <div>
        <div class="order-number">{{ $order['order_number'] }}</div>
        <div class="queue-number">Queue #{{ $order['queue_number'] }}</div>
    </div>
    <div>
        <span class="status-badge status-{{ $order['status'] }}">
            {{ ucfirst($order['status']) }}
        </span>
    </div>
</div>
<div class="order-info">
    <small><i class="fas fa-user"></i> {{ $order['customer_name'] }}</small><br>
    <small><i class="fas fa-{{ $order['dining_type'] == 'dine_in' ? 'chair' : 'box' }}"></i> 
        {{ ucfirst(str_replace('_', ' ', $order['dining_type'])) }}
    </small>
</div>
<div class="order-items">
    @foreach($order['items'] as $item)
    <div class="order-item">
        <span><strong>{{ $item['quantity'] }}x</strong> {{ $item['name'] }}</span>
        <span>₱{{ number_format($item['price'] * $item['quantity'], 2) }}</span>
    </div>
    @if(!empty($item['special_instructions']))
    <div class="order-item">
        <small class="text-muted">📝 {{ $item['special_instructions'] }}</small>
    </div>
    @endif
    @endforeach
</div>
<div class="order-total mt-2">
    <strong>Total: ₱{{ number_format($order['total_amount'], 2) }}</strong>
</div>
<div class="order-actions mt-3">
    @if($order['status'] == 'pending')
    <button class="btn btn-primary btn-sm btn-status" onclick="updateStatus('{{ $order['order_number'] }}', 'preparing')">
        <i class="fas fa-fire"></i> Start Preparing
    </button>
    @endif
    @if($order['status'] == 'preparing')
    <button class="btn btn-success btn-sm btn-status" onclick="updateStatus('{{ $order['order_number'] }}', 'ready')">
        <i class="fas fa-check"></i> Mark Ready
    </button>
    @endif
    @if($order['status'] == 'ready')
    <button class="btn btn-info btn-sm btn-status" onclick="updateStatus('{{ $order['order_number'] }}', 'served')">
        <i class="fas fa-smile"></i> Served
    </button>
    @endif
</div>