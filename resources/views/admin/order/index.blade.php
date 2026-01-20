@extends('admin.layout')

@section('title', 'Kelola Pesanan - Resto Ilham Admin')
@section('page-title', '📦 Kelola Pesanan')

@section('content')
<style>
    .orders-container {
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }

    .filter-section {
        padding: 20px;
        background: #f8f9fa;
        border-bottom: 1px solid #dee2e6;
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
        align-items: center;
    }

    .filter-section select {
        padding: 8px 12px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 0.9rem;
        background: white;
    }

    .table {
        width: 100%;
        border-collapse: collapse;
    }

    .table thead {
        background-color: #f8f9fa;
        border-bottom: 2px solid #dee2e6;
    }

    .table th {
        padding: 15px;
        text-align: left;
        font-weight: 600;
        color: #333;
    }

    .table td {
        padding: 15px;
        border-bottom: 1px solid #dee2e6;
    }

    .table tbody tr:hover {
        background-color: #f8f9fa;
    }

    .order-number {
        font-family: monospace;
        font-weight: 600;
        color: #8B4513;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.85rem;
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

    .action-buttons {
        display: flex;
        gap: 8px;
    }

    .btn-sm {
        padding: 6px 12px;
        font-size: 0.85rem;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-info {
        background-color: #0d6efd;
        color: white;
    }

    .btn-info:hover {
        background-color: #0b5ed7;
    }

    .btn-danger {
        background-color: #dc3545;
        color: white;
    }

    .btn-danger:hover {
        background-color: #c82333;
    }

    .empty-state {
        text-align: center;
        padding: 40px 20px;
        color: #999;
    }

    .price-column {
        font-weight: 600;
        color: #8B4513;
    }

    .items-preview {
        font-size: 0.85rem;
        color: #666;
        max-width: 150px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
</style>

<div class="orders-container">
    <!-- Filter Section -->
    <div class="filter-section">
        <form method="GET" action="/admin/order" style="display: flex; gap: 15px; flex-wrap: wrap;">
            <select name="status" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="preparing" {{ request('status') == 'preparing' ? 'selected' : '' }}>Preparing</option>
                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                <option value="canceled" {{ request('status') == 'canceled' ? 'selected' : '' }}>Canceled</option>
            </select>
        </form>
    </div>

    <!-- Orders Table -->
    @if(count($orders) > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>No. Pesanan</th>
                    <th>Pelanggan</th>
                    <th>Item</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th>Waktu</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                    <tr>
                        <td><span class="order-number">{{ $order->order_number }}</span></td>
                        <td>
                            <strong>{{ $order->customer_name }}</strong><br>
                            <span style="font-size: 0.85rem; color: #999;">{{ $order->customer_phone ?? '-' }}</span>
                        </td>
                        <td>
                            <div class="items-preview">
                                {{ implode(', ', array_column($order->items, 'name')) }}
                            </div>
                        </td>
                        <td class="price-column">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                        <td>
                            <span class="status-badge status-{{ $order->status }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td>
                            <span style="font-size: 0.85rem;">{{ date('d/m/Y H:i', strtotime($order->created_at)) }}</span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="/admin/order/{{ $order->id }}" class="btn-sm btn-info">Lihat Detail</a>
                                <form method="POST" action="/admin/order/{{ $order->id }}" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="empty-state">
            <p style="font-size: 3rem; margin-bottom: 1rem;">📭</p>
            <p>Belum ada pesanan</p>
        </div>
    @endif
</div>

@endsection
