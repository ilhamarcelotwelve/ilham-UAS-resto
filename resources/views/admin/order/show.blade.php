@extends('admin.layout')

@section('title', 'Detail Pesanan - Resto Ilham Admin')
@section('page-title', '📦 Detail Pesanan')

@section('content')
<style>
    .detail-container {
        max-width: 800px;
        margin: 0 auto;
    }

    .detail-card {
        background: white;
        border-radius: 8px;
        padding: 25px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        margin-bottom: 20px;
    }

    .detail-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-bottom: 20px;
        border-bottom: 2px solid #f0f0f0;
        margin-bottom: 20px;
    }

    .order-number {
        font-family: monospace;
        font-size: 1.3rem;
        font-weight: 700;
        color: #8B4513;
    }

    .status-badge {
        display: inline-block;
        padding: 8px 16px;
        border-radius: 20px;
        font-weight: 600;
    }

    .status-pending {
        background-color: #fff3cd;
        color: #856404;
    }

    .status-confirmed {
        background-color: #cfe2ff;
        color: #084298;
    }

    .status-preparing {
        background-color: #e2e3e5;
        color: #383d41;
    }

    .status-ready {
        background-color: #d1e7dd;
        color: #0f5132;
    }

    .status-completed {
        background-color: #d1e7dd;
        color: #0f5132;
    }

    .status-cancelled {
        background-color: #f8d7da;
        color: #842029;
    }

    .info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 30px;
        margin-bottom: 30px;
    }

    .info-section h3 {
        font-size: 0.95rem;
        color: #8B4513;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 15px;
        font-weight: 700;
    }

    .info-row {
        margin-bottom: 12px;
    }

    .info-label {
        font-size: 0.85rem;
        color: #999;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 3px;
    }

    .info-value {
        font-size: 1rem;
        color: #333;
        font-weight: 500;
    }

    .items-section {
        margin: 30px 0;
    }

    .items-section h3 {
        font-size: 0.95rem;
        color: #8B4513;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 15px;
        font-weight: 700;
    }

    .item-list {
        list-style: none;
        padding: 0;
    }

    .item-list li {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px;
        background: #f8f9fa;
        margin-bottom: 8px;
        border-radius: 6px;
        border-left: 3px solid #8B4513;
    }

    .item-info {
        flex: 1;
    }

    .item-name {
        font-weight: 600;
        color: #333;
    }

    .item-qty {
        font-size: 0.85rem;
        color: #999;
        margin-top: 2px;
    }

    .item-price {
        font-weight: 600;
        color: #8B4513;
    }

    .total-section {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px;
        background: var(--secondary);
        border-radius: 6px;
        margin-top: 15px;
    }

    .total-label {
        font-size: 1.1rem;
        font-weight: 700;
        color: #333;
    }

    .total-amount {
        font-size: 1.3rem;
        font-weight: 700;
        color: #8B4513;
    }

    .notes-section {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 6px;
        margin-top: 15px;
        border-left: 3px solid #8B4513;
    }

    .notes-title {
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
    }

    .notes-content {
        color: #666;
        line-height: 1.6;
    }

    .payment-info {
        background: #fff3cd;
        border: 1px solid #ffeaa7;
        color: #856404;
        padding: 12px;
        border-radius: 6px;
        margin-top: 15px;
    }

    .status-form {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
        margin-top: 20px;
    }

    .status-form h3 {
        font-size: 0.95rem;
        color: #8B4513;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 15px;
        font-weight: 700;
    }

    .form-group {
        display: flex;
        gap: 10px;
        margin-bottom: 15px;
    }

    .form-group select {
        flex: 1;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 0.9rem;
    }

    .form-group button {
        padding: 10px 20px;
        background: #8B4513;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s;
    }

    .form-group button:hover {
        background: #A0522D;
    }

    .action-buttons {
        display: flex;
        gap: 10px;
        margin-top: 20px;
    }

    .btn {
        padding: 10px 20px;
        text-decoration: none;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s;
        text-align: center;
        flex: 1;
    }

    .btn-secondary {
        background: #6c757d;
        color: white;
    }

    .btn-secondary:hover {
        background: #5a6268;
    }

    .btn-danger {
        background: #dc3545;
        color: white;
    }

    .btn-danger:hover {
        background: #c82333;
    }
</style>

<div class="detail-container">
    <!-- Order Header -->
    <div class="detail-card">
        <div class="detail-header">
            <div>
                <div style="font-size: 0.85rem; color: #999; margin-bottom: 5px;">NOMOR PESANAN</div>
                <div class="order-number">{{ $order->order_number }}</div>
            </div>
            <span class="status-badge status-{{ $order->status }}">
                {{ ucfirst($order->status) }}
            </span>
        </div>

        <!-- Info Grid -->
        <div class="info-grid">
            <!-- Customer Info -->
            <div>
                <h3>👤 Data Pelanggan</h3>
                <div class="info-row">
                    <div class="info-label">Nama</div>
                    <div class="info-value">{{ $order->customer_name }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">No. Telepon</div>
                    <div class="info-value">{{ $order->customer_phone ?? '-' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Metode Pembayaran</div>
                    <div class="info-value">{{ ucfirst($order->payment_method) }}</div>
                </div>
            </div>

            <!-- Order Info -->
            <div>
                <h3>📅 Informasi Pesanan</h3>
                <div class="info-row">
                    <div class="info-label">Tanggal Pesanan</div>
                    <div class="info-value">{{ date('d/m/Y H:i', strtotime($order->created_at)) }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Status</div>
                    <div class="info-value">
                        <span class="status-badge status-{{ $order->status }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Items -->
        <div class="items-section">
            <h3>🛒 Detail Item</h3>
            <ul class="item-list">
                @foreach($order->items as $item)
                    <li>
                        <div class="item-info">
                            <div class="item-name">{{ $item['name'] }}</div>
                            <div class="item-qty">{{ $item['qty'] }}x @ Rp {{ number_format($item['price'], 0, ',', '.') }}</div>
                        </div>
                        <div class="item-price">Rp {{ number_format($item['qty'] * $item['price'], 0, ',', '.') }}</div>
                    </li>
                @endforeach
            </ul>

            <div class="total-section">
                <div class="total-label">TOTAL PEMBAYARAN:</div>
                <div class="total-amount">Rp {{ number_format($order->total_price, 0, ',', '.') }}</div>
            </div>

            @if($order->notes)
                <div class="notes-section">
                    <div class="notes-title">📝 Catatan:</div>
                    <div class="notes-content">{{ $order->notes }}</div>
                </div>
            @endif

            <div class="payment-info">
                💳 Pembayaran manual saat pengambilan pesanan
            </div>
        </div>
    </div>

    <!-- Status Update Form -->
    @if($order->status !== 'canceled' && $order->status !== 'completed')
        <div class="detail-card">
            <div class="status-form">
                <h3>⚙️ Update Status</h3>
                <form method="POST" action="/admin/order/{{ $order->id }}/update-status">
                    @csrf
                    <div class="form-group">
                        <select name="status" required>
                            <option value="">Pilih Status Baru</option>
                            <option value="pending" {{ $order->status === 'pending' ? 'disabled' : '' }}>Pending</option>
                            <option value="preparing" {{ $order->status === 'preparing' ? 'disabled' : '' }}>Preparing</option>
                            <option value="completed">Completed</option>
                            <option value="canceled">Canceled</option>
                        </select>
                        <button type="submit">✓ Update</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Action Buttons -->
    <div class="action-buttons">
        <a href="/admin/order" class="btn btn-secondary">← Kembali</a>
        <form method="POST" action="/admin/order/{{ $order->id }}" style="flex: 1;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus pesanan ini?')">🗑️ Hapus</button>
        </form>
    </div>
</div>

@endsection
