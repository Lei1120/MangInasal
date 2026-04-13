<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Mang Inasal Kiosk</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        
        .header { background: linear-gradient(135deg, #2d7a3a 0%, #1a4d23 100%); color: white; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center; position: fixed; top: 0; left: 0; right: 0; z-index: 1000; }
        .logo h1 { font-size: 24px; }
        .cart-icon { position: relative; cursor: pointer; background: rgba(255,255,255,0.2); padding: 10px 15px; border-radius: 50px; }
        .cart-count { position: absolute; top: -5px; right: -5px; background: #FFC107; color: #1a4d23; border-radius: 50%; padding: 2px 8px; font-size: 12px; font-weight: bold; }
        
        .main-container { display: flex; margin-top: 80px; min-height: calc(100vh - 80px); }
        .menu-section { flex: 2; padding: 20px; overflow-y: auto; height: calc(100vh - 80px); }
        .cart-sidebar { width: 380px; background: white; border-left: 2px solid #ddd; display: flex; flex-direction: column; height: calc(100vh - 80px); position: sticky; top: 80px; }
        
        .categories { display: flex; gap: 10px; margin-bottom: 20px; flex-wrap: wrap; }
        .category-btn { padding: 10px 24px; background: white; border: 2px solid #2d7a3a; color: #2d7a3a; border-radius: 25px; cursor: pointer; font-weight: 600; }
        .category-btn.active { background: #2d7a3a; color: white; }
        .category-btn:hover { background: #FFC107; border-color: #FFC107; color: #333; }
        
        .menu-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px; }
        .menu-item { background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1); transition: all 0.3s; }
        .menu-item:hover { transform: translateY(-5px); box-shadow: 0 8px 25px rgba(45,122,58,0.2); }
        .menu-item-image { width: 100%; height: 200px; object-fit: cover; background: linear-gradient(135deg, #f0f0f0, #e0e0e0); display: flex; align-items: center; justify-content: center; font-size: 48px; color: #2d7a3a; }
        .menu-item-content { padding: 15px; }
        .menu-item h3 { font-size: 18px; margin-bottom: 5px; color: #333; }
        .menu-item p { font-size: 13px; color: #666; margin-bottom: 10px; }
        .price { font-size: 22px; font-weight: bold; color: #2d7a3a; margin-bottom: 10px; }
        .add-btn { width: 100%; padding: 10px; background: #2d7a3a; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; }
        .add-btn:hover { background: #FFC107; color: #333; }
        
        .cart-header { padding: 20px; background: #2d7a3a; color: white; font-size: 20px; font-weight: bold; }
        .cart-items { flex: 1; overflow-y: auto; padding: 15px; }
        .cart-item { background: #f9f9f9; padding: 10px; margin-bottom: 10px; border-radius: 10px; border-left: 3px solid #FFC107; }
        .cart-item-title { font-weight: bold; }
        .cart-item-details { display: flex; justify-content: space-between; align-items: center; margin-top: 8px; }
        .quantity-controls { display: flex; align-items: center; gap: 10px; }
        .quantity-controls button { background: #2d7a3a; color: white; border: none; width: 25px; height: 25px; border-radius: 50%; cursor: pointer; }
        .cart-footer { padding: 20px; border-top: 2px solid #ddd; }
        .total { font-size: 22px; font-weight: bold; text-align: right; margin-bottom: 15px; }
        .checkout-btn { width: 100%; padding: 12px; background: #FFC107; color: #333; border: none; border-radius: 10px; cursor: pointer; font-weight: bold; font-size: 16px; }
        .clear-cart-btn { width: 100%; padding: 10px; background: #dc3545; color: white; border: none; border-radius: 10px; cursor: pointer; margin-top: 10px; }
        .empty-cart { text-align: center; color: #999; padding: 40px; }
        .admin-link { position: fixed; bottom: 20px; right: 20px; background: #333; color: white; padding: 10px 15px; border-radius: 5px; text-decoration: none; font-size: 12px; }
        
        .notification { position: fixed; bottom: 20px; right: 20px; background: #2d7a3a; color: white; padding: 12px 20px; border-radius: 10px; z-index: 2000; animation: slideIn 0.3s ease; }
        @keyframes slideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
        .loading { text-align: center; padding: 40px; color: #2d7a3a; }
        
        @media (max-width: 768px) { .cart-sidebar { width: 100%; position: fixed; bottom: 0; left: 0; right: 0; height: 50%; z-index: 1000; display: none; } .menu-section { flex: 1; } }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">
            <h1>🍗 Mang Inasal Kiosk</h1>
        </div>
        <div class="cart-icon" onclick="toggleCart()">
            <i class="fas fa-shopping-cart"></i>
            <span id="cart-count" class="cart-count">0</span>
        </div>
    </div>
    
    <div class="main-container">
        <div class="menu-section">
            <div class="categories" id="categories"></div>
            <div id="menu-items" class="menu-grid"><div class="loading">Loading menu...</div></div>
        </div>
        
        <div class="cart-sidebar" id="cart-sidebar">
            <div class="cart-header"><i class="fas fa-shopping-cart"></i> Your Order</div>
            <div class="cart-items" id="cart-items"><div class="empty-cart">Your cart is empty</div></div>
            <div class="cart-footer">
                <div class="total">Total: <span id="cart-total">₱0.00</span></div>
                <button class="checkout-btn" onclick="checkout()"><i class="fas fa-credit-card"></i> Checkout</button>
                <button class="clear-cart-btn" onclick="clearCart()"><i class="fas fa-trash"></i> Clear Cart</button>
            </div>
        </div>
    </div>
    
    <a href="/login" class="admin-link"><i class="fas fa-user-shield"></i> Admin Login</a>

    <script>
        let currentCategory = 'all';
        let menuData = [];
        
        // Load categories and menu
        function loadCategories() {
            fetch('/kiosk/menu')
                .then(response => response.json())
                .then(data => {
                    menuData = data;
                    const categories = ['all', ...new Set(data.map(item => item.category || 'Uncategorized'))];
                    const html = categories.map(cat => `
                        <button class="category-btn ${cat === currentCategory ? 'active' : ''}" onclick="filterByCategory('${cat}')">
                            ${cat === 'all' ? '🍗 All Items' : cat}
                        </button>
                    `).join('');
                    document.getElementById('categories').innerHTML = html;
                    loadMenu();
                })
                .catch(error => console.error('Error:', error));
        }
        
        function filterByCategory(category) {
            currentCategory = category;
            loadMenu();
            document.querySelectorAll('.category-btn').forEach(btn => btn.classList.remove('active'));
            if (event && event.target) event.target.classList.add('active');
        }
        
        function loadMenu() {
            let filtered = menuData;
            if (currentCategory !== 'all') {
                filtered = menuData.filter(item => (item.category || 'Uncategorized') === currentCategory);
            }
            
            if (!filtered || filtered.length === 0) {
                document.getElementById('menu-items').innerHTML = '<div class="loading">No items found</div>';
                return;
            }
            
            const html = filtered.map(item => `
                <div class="menu-item">
                    ${item.image ? 
                        `<img src="${item.image}" alt="${item.name}" class="menu-item-image" onerror="this.src='/src/images/placeholder.webp'">` :
                        `<div class="menu-item-image"><i class="fas fa-drumstick-bite"></i></div>`
                    }
                    <div class="menu-item-content">
                        <h3>${escapeHtml(item.name)}</h3>
                        <p>${escapeHtml(item.description || 'Delicious Mang Inasal meal')}</p>
                        <div class="price">₱${parseFloat(item.price).toFixed(2)}</div>
                        <button class="add-btn" onclick="addToCart(${item.id})">
                            <i class="fas fa-cart-plus"></i> Add to Order
                        </button>
                    </div>
                </div>
            `).join('');
            document.getElementById('menu-items').innerHTML = html;
        }
        
        function escapeHtml(text) {
            if (!text) return '';
            return String(text).replace(/[&<>]/g, function(m) {
                if (m === '&') return '&amp;';
                if (m === '<') return '&lt;';
                if (m === '>') return '&gt;';
                return m;
            });
        }
        
        function addToCart(productId) {
            fetch('/kiosk/cart/add', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: JSON.stringify({ product_id: productId, quantity: 1 })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    updateCartDisplay();
                    showNotification(data.message || 'Added to cart!');
                }
            })
            .catch(error => console.error('Error:', error));
        }
        
        function updateCartDisplay() {
            fetch('/kiosk/cart')
                .then(response => response.json())
                .then(data => {
                    document.getElementById('cart-count').textContent = data.count || 0;
                    document.getElementById('cart-total').textContent = data.total_formatted || '₱0.00';
                    
                    if (!data.cart || data.cart.length === 0) {
                        document.getElementById('cart-items').innerHTML = '<div class="empty-cart"><i class="fas fa-shopping-basket"></i><br>Your cart is empty</div>';
                        return;
                    }
                    
                    const html = data.cart.map(item => `
                        <div class="cart-item">
                            <div class="cart-item-title">${escapeHtml(item.name)}</div>
                            <div class="cart-item-details">
                                <div>₱${parseFloat(item.price).toFixed(2)}</div>
                                <div class="quantity-controls">
                                    <button onclick="updateQuantity(${item.id}, -1)">-</button>
                                    <span>${item.quantity}</span>
                                    <button onclick="updateQuantity(${item.id}, 1)">+</button>
                                    <button onclick="removeItem(${item.id})" style="background:#dc3545">×</button>
                                </div>
                                <div><strong>₱${(item.price * item.quantity).toFixed(2)}</strong></div>
                            </div>
                        </div>
                    `).join('');
                    document.getElementById('cart-items').innerHTML = html;
                })
                .catch(error => console.error('Error updating cart:', error));
        }
        
        function updateQuantity(productId, delta) {
            fetch('/kiosk/cart/update', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: JSON.stringify({ product_id: productId, quantity: delta })
            })
            .then(response => response.json())
            .then(data => { if (data.success) updateCartDisplay(); });
        }
        
        function removeItem(productId) {
            fetch('/kiosk/cart/remove', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: JSON.stringify({ product_id: productId })
            })
            .then(response => response.json())
            .then(data => { if (data.success) { updateCartDisplay(); showNotification('Item removed'); } });
        }
        
        function clearCart() {
            if (confirm('Clear all items from cart?')) {
                fetch('/kiosk/cart/clear', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
                })
                .then(() => { updateCartDisplay(); showNotification('Cart cleared'); });
            }
        }
        
        function checkout() { 
            window.location.href = '/kiosk/checkout'; 
        }
        
        function toggleCart() { 
            const sidebar = document.getElementById('cart-sidebar'); 
            sidebar.style.display = sidebar.style.display === 'none' ? 'flex' : 'none'; 
        }
        
        function showNotification(message) { 
            const notif = document.createElement('div'); 
            notif.className = 'notification'; 
            notif.innerHTML = `<i class="fas fa-check-circle"></i> ${message}`; 
            document.body.appendChild(notif); 
            setTimeout(() => notif.remove(), 3000); 
        }
        
        // Initialize
        loadCategories();
        updateCartDisplay();
    </script>
</body>
</html>