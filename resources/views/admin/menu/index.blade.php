@extends('admin.layout')

@section('title', 'Menu Management - Resto Ilham Admin')
@section('page-title', '📋 Manajemen Menu')

@section('content')
<style>
    .menu-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .filter-section {
        background: white;
        padding: 15px 20px;
        border-radius: 8px;
        margin-bottom: 20px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .filter-group {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }

    .filter-group select {
        padding: 8px 12px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 0.9rem;
    }

    .menu-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 20px;
    }

    .menu-card {
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .menu-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
    }

    .menu-card-header {
        background: linear-gradient(135deg, #8B4513 0%, #D2691E 100%);
        color: white;
        padding: 15px;
        text-align: center;
    }

    .menu-card-title {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .menu-card-category {
        font-size: 0.85rem;
        opacity: 0.9;
    }

    .menu-card-body {
        padding: 15px;
    }

    .menu-price {
        font-size: 1.5rem;
        font-weight: 700;
        color: #8B4513;
        margin-bottom: 10px;
    }

    .menu-stok {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px;
        background-color: #f8f9fa;
        border-radius: 6px;
        margin-bottom: 15px;
    }

    .stok-label {
        font-size: 0.85rem;
        color: #666;
    }

    .stok-value {
        font-weight: 600;
        color: #333;
        font-size: 1.1rem;
    }

    .stok-low {
        color: #dc3545;
    }

    .menu-card-actions {
        display: flex;
        gap: 8px;
    }

    .menu-card-actions a,
    .menu-card-actions button {
        flex: 1;
        padding: 8px 12px;
        text-align: center;
        text-decoration: none;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 0.85rem;
        font-weight: 600;
        transition: all 0.3s;
    }

    .edit-btn {
        background-color: #8B4513;
        color: white;
    }

    .edit-btn:hover {
        background-color: #A0522D;
    }

    .delete-btn {
        background-color: #dc3545;
        color: white;
    }

    .delete-btn:hover {
        background-color: #c82333;
    }

    .quick-update-form {
        display: flex;
        gap: 8px;
        margin-top: 10px;
    }

    .quick-update-form input {
        flex: 1;
        padding: 6px 10px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 0.85rem;
    }

    .quick-update-form button {
        padding: 6px 12px;
        background-color: #28a745;
        color: white;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 0.85rem;
    }

    .quick-update-form button:hover {
        background-color: #218838;
    }

    .empty-state {
        text-align: center;
        padding: 40px 20px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .empty-state-icon {
        font-size: 3rem;
        margin-bottom: 15px;
    }

    .empty-state-text {
        color: #666;
        margin-bottom: 20px;
    }
</style>

<div class="menu-header">
    <h2>Daftar Menu</h2>
    <a href="/admin/menu/create" class="btn">+ Tambah Menu</a>
</div>

@if (count($menus) > 0)
    <div class="filter-section">
        <form method="GET" action="/admin/menu" class="filter-group">
            <select name="category">
                <option value="">Semua Kategori</option>
                <option value="Kopi" {{ request('category') == 'Kopi' ? 'selected' : '' }}>Kopi</option>
                <option value="Minuman Dingin" {{ request('category') == 'Minuman Dingin' ? 'selected' : '' }}>Minuman Dingin</option>
                <option value="Makanan" {{ request('category') == 'Makanan' ? 'selected' : '' }}>Makanan</option>
            </select>
            <button type="submit" class="btn">Filter</button>
        </form>
    </div>

    <div class="menu-grid">
        @foreach($menus as $menu)
            <div class="menu-card">
                <div class="menu-card-header">
                    <div class="menu-card-title">{{ $menu->name }}</div>
                    <div class="menu-card-category">{{ $menu->category }}</div>
                </div>
                <div class="menu-card-body">
                    <div class="menu-price">Rp {{ number_format($menu->price, 0, ',', '.') }}</div>
                    
                    <div class="menu-stok">
                        <span class="stok-label">Stok:</span>
                        <span class="stok-value {{ $menu->stok < 20 ? 'stok-low' : '' }}">{{ $menu->stok }} unit</span>
                    </div>

                    @if($menu->description)
                        <p style="font-size: 0.9rem; color: #666; margin-bottom: 15px;">
                            {{ substr($menu->description, 0, 60) }}{{ strlen($menu->description) > 60 ? '...' : '' }}
                        </p>
                    @endif

                    <!-- Quick Update Stok -->
                    <form method="POST" action="/admin/menu/{{ $menu->id }}/update-stok" class="quick-update-form">
                        @csrf
                        <input type="number" name="stok" value="{{ $menu->stok }}" min="0" required>
                        <button type="submit">Update</button>
                    </form>

                    <div class="menu-card-actions" style="margin-top: 10px;">
                        <a href="/admin/menu/{{ $menu->id }}/edit" class="edit-btn">Edit</a>
                        <form method="POST" action="/admin/menu/{{ $menu->id }}" style="flex: 1;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="delete-btn" onclick="return confirm('Yakin ingin menghapus?')" style="width: 100%; padding: 8px;">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="empty-state">
        <div class="empty-state-icon">📭</div>
        <p class="empty-state-text">Belum ada menu yang ditambahkan</p>
        <a href="/admin/menu/create" class="btn">+ Tambah Menu Pertama</a>
    </div>
@endif

@endsection
