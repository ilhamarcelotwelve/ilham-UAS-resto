@extends('layouts.app')

@section('title', 'Order Menu - Resto Ilham')

@section('content')
<style>
    .order-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 2rem;
    }

    .order-header {
        text-align: center;
        margin-bottom: 3rem;
    }

    .order-header h1 {
        font-size: 2.5rem;
        color: var(--primary);
        margin-bottom: 0.5rem;
    }

    .order-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 2rem;
        margin-bottom: 2rem;
    }

    .menu-list {
        background: white;
        border-radius: 8px;
        padding: 2rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .menu-list h2 {
        color: var(--primary);
        margin-bottom: 1.5rem;
        font-size: 1.5rem;
    }

    .menu-items {
        display: grid;
        gap: 1rem;
    }

    .menu-item-card {
        background: #f8f9fa;
        padding: 1rem;
        border-radius: 6px;
        border-left: 4px solid var(--accent);
        transition: all 0.3s;
        cursor: pointer;
    }

    .menu-item-card:hover {
        background: #f0f1f3;
        transform: translateX(5px);
    }

    .item-name {
        font-weight: 600;
        color: var(--primary);
        margin-bottom: 0.3rem;
    }

    .item-category {
        font-size: 0.85rem;
        color: #999;
        margin-bottom: 0.5rem;
    }

    .item-description {
        font-size: 0.9rem;
        color: #666;
        margin-bottom: 0.8rem;
    }

    .item-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .item-price {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--accent);
    }

    .item-qty {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .qty-btn {
        width: 28px;
        height: 28px;
        border: none;
        border-radius: 4px;
        background: var(--primary);
        color: white;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s;
    }

    .qty-btn:hover {
        background: var(--accent);
    }

    .qty-input {
        width: 40px;
        text-align: center;
        border: 1px solid #ddd;
        border-radius: 4px;
        padding: 4px;
        font-weight: 600;
    }

    .cart-sidebar {
        position: sticky;
        top: 2rem;
        height: fit-content;
    }

    .cart-box {
        background: white;
        border-radius: 8px;
        padding: 1.5rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .cart-title {
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 1rem;
        border-bottom: 2px solid var(--secondary);
        padding-bottom: 1rem;
    }

    .cart-items {
        max-height: 300px;
        overflow-y: auto;
        margin-bottom: 1rem;
    }

    .cart-item {
        padding: 0.8rem 0;
        border-bottom: 1px solid #eee;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .cart-item:last-child {
        border-bottom: none;
    }

    .cart-item-info {
        flex: 1;
    }

    .cart-item-name {
        font-weight: 600;
        color: #333;
        font-size: 0.9rem;
    }

    .cart-item-qty {
        font-size: 0.85rem;
        color: #999;
    }

    .cart-item-remove {
        background: #dc3545;
        color: white;
        border: none;
        border-radius: 3px;
        padding: 3px 8px;
        cursor: pointer;
        font-size: 0.8rem;
        transition: all 0.3s;
    }

    .cart-item-remove:hover {
        background: #c82333;
    }

    .cart-summary {
        padding: 1rem 0;
        border-top: 2px solid var(--secondary);
        margin-bottom: 1rem;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 0.5rem;
    }

    .summary-total {
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--accent);
    }

    .checkout-form {
        background: var(--secondary);
        padding: 1.5rem;
        border-radius: 6px;
        margin-top: 1rem;
    }

    .form-group {
        margin-bottom: 1rem;
    }

    .form-group label {
        display: block;
        font-weight: 600;
        color: var(--primary);
        margin-bottom: 0.4rem;
        font-size: 0.9rem;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 0.6rem;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 0.9rem;
        font-family: inherit;
    }

    .form-group textarea {
        resize: vertical;
        min-height: 60px;
    }

    .checkout-btn {
        width: 100%;
        padding: 0.8rem;
        background: var(--primary);
        color: white;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        margin-top: 0.5rem;
    }

    .checkout-btn:hover:not(:disabled) {
        background: var(--accent);
        transform: translateY(-2px);
    }

    .checkout-btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .empty-cart-msg {
        text-align: center;
        padding: 2rem;
        color: #999;
    }

    .alert {
        padding: 1rem;
        border-radius: 6px;
        margin-bottom: 1.5rem;
    }

    .alert-error {
        background-color: #fee;
        border: 1px solid #fcc;
        color: #c33;
    }

    .alert-success {
        background-color: #efe;
        border: 1px solid #cfc;
        color: #3c3;
    }

    @media (max-width: 768px) {
        .order-grid {
            grid-template-columns: 1fr;
        }

        .cart-sidebar {
            position: static;
            top: auto;
        }

        .order-header h1 {
            font-size: 1.8rem;
        }
    }
</style>

<div class="order-container">
    <div class="order-header">
        <h1>📋 Pesan Menu Favorit Anda</h1>
        <p>Pilih menu di bawah ini dan isi data diri Anda untuk melakukan pemesanan</p>
    </div>

    @if (session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    <div class="order-grid">
        <!-- Menu List -->
        <div class="menu-list">
            <h2>🍽️ Daftar Menu</h2>
            <div class="menu-items">
                @forelse($menus as $menu)
                    <div class="menu-item-card">
                        <div class="item-name">{{ $menu->name }}</div>
                        <div class="item-category">{{ $menu->category }}</div>
                        @if($menu->description)
                            <div class="item-description">{{ $menu->description }}</div>
                        @endif
                        <div class="item-footer">
                            <div class="item-price">Rp {{ number_format($menu->price, 0, ',', '.') }}</div>
                            <div class="item-qty">
                                <button class="qty-btn" onclick="decreaseQty({{ $menu->id }})">-</button>
                                <input type="number" class="qty-input" id="qty-{{ $menu->id }}" data-price="{{ $menu->price }}" data-name="{{ $menu->name }}" value="0" min="0" onchange="updateQty({{ $menu->id }})">
                                <button class="qty-btn" onclick="increaseQty({{ $menu->id }})">+</button>
                            </div>
                        </div>
                    </div>
                @empty
                    <p style="text-align: center; color: #999; padding: 2rem;">Menu tidak tersedia</p>
                @endforelse
            </div>
        </div>

        <!-- Cart Sidebar -->
        <div class="cart-sidebar">
            <div class="cart-box">
                <div class="cart-title">🛒 Pesanan Anda</div>
                
                <div class="cart-items" id="cartItems">
                    <div class="empty-cart-msg">Belum ada pesanan</div>
                </div>

                <div class="cart-summary">
                    <div class="summary-row">
                        <span>Subtotal:</span>
                        <span id="subtotal">Rp 0</span>
                    </div>
                    <div class="summary-row" style="margin-bottom: 0;">
                        <span class="summary-total">Total:</span>
                        <span class="summary-total" id="total">Rp 0</span>
                    </div>
                </div>

                <!-- Checkout Form -->
                <form method="POST" action="/order" id="orderForm" class="checkout-form">
                    @csrf
                    
                    <div class="form-group">
                        <label for="customer_name">Nama Pemesan *</label>
                        <input type="text" id="customer_name" name="customer_name" required placeholder="Nama Anda" value="{{ old('customer_name') }}">
                    </div>

                    <div class="form-group">
                        <label for="customer_phone">No. Telepon</label>
                        <input type="tel" id="customer_phone" name="customer_phone" placeholder="08xx xxxx xxxx" value="{{ old('customer_phone') }}">
                    </div>

                    <div class="form-group">
                        <label for="notes">Catatan Khusus</label>
                        <textarea id="notes" name="notes" placeholder="Contoh: Tidak perlu gula, Es perbanyak, dll...">{{ old('notes') }}</textarea>
                    </div>

                    <input type="hidden" id="items" name="items" value="[]">
                    <input type="hidden" id="total_price" name="total_price" value="0">

                    <button type="submit" class="checkout-btn" id="checkoutBtn" disabled>
                        ✓ Pesan Sekarang
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    let cart = {};
    let totalPrice = 0;

    function increaseQty(menuId) {
        const input = document.getElementById(`qty-${menuId}`);
        input.value = parseInt(input.value || 0) + 1;
        updateQty(menuId);
    }

    function decreaseQty(menuId) {
        const input = document.getElementById(`qty-${menuId}`);
        const value = parseInt(input.value || 0);
        if (value > 0) {
            input.value = value - 1;
            updateQty(menuId);
        }
    }

    function updateQty(menuId) {
        const input = document.getElementById(`qty-${menuId}`);
        const qty = parseInt(input.value || 0);
        const priceStr = input.getAttribute('data-price');
        const price = priceStr ? parseInt(priceStr) : 0;
        const name = input.getAttribute('data-name') || '';

        console.log(`Menu ${menuId}: qty=${qty}, price=${price}, priceStr="${priceStr}", name="${name}"`);

        if (qty > 0) {
            cart[menuId] = {
                id: menuId,
                name: name,
                qty: qty,
                price: price
            };
        } else {
            delete cart[menuId];
        }

        updateCart();
    }

    function removeFromCart(menuId) {
        delete cart[menuId];
        document.getElementById(`qty-${menuId}`).value = 0;
        updateCart();
    }

    function updateCart() {
        const cartItems = document.getElementById('cartItems');
        totalPrice = 0;

        if (Object.keys(cart).length === 0) {
            cartItems.innerHTML = '<div class="empty-cart-msg">Belum ada pesanan</div>';
            document.getElementById('checkoutBtn').disabled = true;
        } else {
            let html = '';
            for (let menuId in cart) {
                const item = cart[menuId];
                const itemTotal = item.qty * item.price;
                totalPrice += itemTotal;

                html += `
                    <div class="cart-item">
                        <div class="cart-item-info">
                            <div class="cart-item-name">${item.name}</div>
                            <div class="cart-item-qty">${item.qty}x @ Rp ${item.price.toLocaleString('id-ID')}</div>
                        </div>
                        <button type="button" class="cart-item-remove" onclick="removeFromCart(${menuId})">Hapus</button>
                    </div>
                `;
            }
            cartItems.innerHTML = html;
            document.getElementById('checkoutBtn').disabled = false;
        }

        document.getElementById('subtotal').textContent = `Rp ${totalPrice.toLocaleString('id-ID')}`;
        document.getElementById('total').textContent = `Rp ${totalPrice.toLocaleString('id-ID')}`;
        document.getElementById('items').value = JSON.stringify(Object.values(cart));
        document.getElementById('total_price').value = totalPrice;
    }

    // Initialize cart on page load
    document.addEventListener('DOMContentLoaded', function() {
        updateCart();
    });
</script>
@endsection
