@extends('layouts.app')

@section('title', 'Pesanan Berhasil - Resto Ilham')

@section('content')
<style>
    .success-container {
        max-width: 600px;
        margin: 0 auto;
        padding: 2rem;
        text-align: center;
    }

    .success-card {
        background: white;
        border-radius: 12px;
        padding: 3rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        margin: 2rem 0;
    }

    .success-icon {
        font-size: 4rem;
        margin-bottom: 1rem;
        animation: bounce 0.6s ease;
    }

    @keyframes bounce {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.1); }
    }

    .success-title {
        font-size: 2rem;
        color: var(--primary);
        margin-bottom: 1rem;
        font-weight: 700;
    }

    .success-text {
        color: #666;
        margin-bottom: 2rem;
        line-height: 1.6;
    }

    .order-details {
        background: var(--secondary);
        padding: 1.5rem;
        border-radius: 8px;
        margin: 2rem 0;
        text-align: left;
    }

    .detail-row {
        display: flex;
        justify-content: space-between;
        padding: 0.8rem 0;
        border-bottom: 1px solid rgba(0, 0, 0, 0.1);
    }

    .detail-row:last-child {
        border-bottom: none;
    }

    .detail-label {
        color: var(--primary);
        font-weight: 600;
    }

    .detail-value {
        color: #333;
        font-weight: 500;
    }

    .items-list {
        background: #f8f9fa;
        padding: 1.5rem;
        border-radius: 8px;
        margin: 2rem 0;
        text-align: left;
    }

    .items-title {
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 1rem;
    }

    .item-row {
        display: flex;
        justify-content: space-between;
        padding: 0.6rem 0;
        border-bottom: 1px solid #ddd;
    }

    .item-row:last-child {
        border-bottom: none;
    }

    .item-name {
        color: #333;
    }

    .item-qty {
        color: #999;
        font-size: 0.9rem;
    }

    .item-price {
        color: var(--accent);
        font-weight: 600;
    }

    .total-row {
        display: flex;
        justify-content: space-between;
        padding: 1rem 0;
        border-top: 2px solid var(--primary);
        margin-top: 1rem;
        font-weight: 700;
        color: var(--accent);
        font-size: 1.2rem;
    }

    .payment-info {
        background: #fff3cd;
        border: 1px solid #ffeaa7;
        color: #856404;
        padding: 1rem;
        border-radius: 6px;
        margin: 1.5rem 0;
    }

    .payment-info h4 {
        margin-bottom: 0.5rem;
    }

    .action-buttons {
        display: flex;
        gap: 1rem;
        margin: 2rem 0;
        flex-wrap: wrap;
    }

    .btn {
        flex: 1;
        padding: 1rem;
        text-decoration: none;
        border-radius: 6px;
        font-weight: 600;
        transition: all 0.3s;
        border: none;
        cursor: pointer;
        font-size: 1rem;
    }

    .btn-primary {
        background: var(--primary);
        color: white;
    }

    .btn-primary:hover {
        background: var(--accent);
        transform: translateY(-2px);
    }

    .btn-secondary {
        background: #6c757d;
        color: white;
    }

    .btn-secondary:hover {
        background: #5a6268;
        transform: translateY(-2px);
    }

    .track-link {
        color: var(--primary);
        font-weight: 600;
        text-decoration: none;
        transition: color 0.3s;
    }

    .track-link:hover {
        color: var(--accent);
    }
</style>

<div class="success-container">
    <div class="success-card">
        <div class="success-icon">✓</div>
        <h1 class="success-title">Pesanan Berhasil!</h1>
        <p class="success-text">
            Terima kasih telah memesan di Resto Ilham kami. Pesanan Anda telah diterima dan akan segera diproses.
        </p>

        <!-- Order Details -->
        <div class="order-details">
            <div class="detail-row">
                <span class="detail-label">No. Pesanan:</span>
                <span class="detail-value" style="font-family: monospace; color: var(--accent); font-weight: 700;">{{ $order_number }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Atas Nama:</span>
                <span class="detail-value">{{ $customer_name }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Total Pembayaran:</span>
                <span class="detail-value" style="color: var(--accent); font-weight: 700; font-size: 1.1rem;">Rp {{ number_format($total_price, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- Items List -->
        <div class="items-list">
            <div class="items-title">📦 Detail Pesanan</div>
            @foreach($items as $item)
                <div class="item-row">
                    <div style="flex: 1;">
                        <div class="item-name">{{ $item['name'] }}</div>
                        <div class="item-qty">{{ $item['qty'] }}x @ Rp {{ number_format($item['price'], 0, ',', '.') }}</div>
                    </div>
                    <div class="item-price">Rp {{ number_format($item['qty'] * $item['price'], 0, ',', '.') }}</div>
                </div>
            @endforeach
            <div class="total-row">
                <span>Total:</span>
                <span>Rp {{ number_format($total_price, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- Payment Info -->
        <div class="payment-info">
            <h4>💳 Metode Pembayaran</h4>
            <p>Pembayaran manual saat pengambilan pesanan di lokasi Resto Ilham kami.</p>
        </div>

        <!-- Action Buttons -->
        <div class="action-buttons">
            <a href="/" class="btn btn-secondary">← Kembali ke Beranda</a>
            <a href="/order" class="btn btn-secondary">Pesan Lagi</a>
        </div>

        <!-- Track Order -->
        <p style="margin-top: 2rem; color: #666;">
            Anda dapat melacak status pesanan dengan nomor pesanan Anda.
        </p>
    </div>
</div>
@endsection
