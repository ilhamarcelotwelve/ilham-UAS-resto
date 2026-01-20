@extends('admin.layout')

@section('title', 'Edit Menu - Resto Ilham Admin')
@section('page-title', '✏️ Edit Menu')

@section('content')
<style>
    .form-container {
        max-width: 600px;
        background: white;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #333;
        font-size: 0.95rem;
    }

    .form-group input,
    .form-group textarea,
    .form-group select {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 1rem;
        font-family: inherit;
        transition: border-color 0.3s;
    }

    .form-group textarea {
        resize: vertical;
        min-height: 100px;
    }

    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus {
        outline: none;
        border-color: #8B4513;
        box-shadow: 0 0 0 3px rgba(139, 69, 19, 0.1);
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .form-actions {
        display: flex;
        gap: 15px;
        margin-top: 30px;
    }

    .form-actions button,
    .form-actions a {
        flex: 1;
        padding: 12px 20px;
        border: none;
        border-radius: 6px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        text-align: center;
        transition: all 0.3s;
    }

    .btn-submit {
        background-color: #28a745;
        color: white;
    }

    .btn-submit:hover {
        background-color: #218838;
        transform: translateY(-2px);
    }

    .btn-cancel {
        background-color: #6c757d;
        color: white;
    }

    .btn-cancel:hover {
        background-color: #5a6268;
    }

    .error-message {
        color: #dc3545;
        font-size: 0.85rem;
        margin-top: 5px;
    }

    .menu-info {
        background-color: #f8f9fa;
        padding: 15px;
        border-radius: 6px;
        margin-bottom: 20px;
    }

    .menu-info-item {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
    }

    .menu-info-label {
        color: #666;
        font-weight: 500;
    }

    .menu-info-value {
        color: #333;
        font-weight: 600;
    }
</style>

<div class="form-container">
    <!-- Menu Info Display -->
    <div class="menu-info">
        <div class="menu-info-item">
            <span class="menu-info-label">ID Menu:</span>
            <span class="menu-info-value">#{{ $menu->id }}</span>
        </div>
        <div class="menu-info-item">
            <span class="menu-info-label">Dibuat:</span>
            <span class="menu-info-value">{{ date('d/m/Y H:i', strtotime($menu->created_at)) }}</span>
        </div>
    </div>

    <form method="POST" action="/admin/menu/{{ $menu->id }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name">Nama Menu <span style="color: red;">*</span></label>
            <input type="text" id="name" name="name" required placeholder="Contoh: Cappuccino" value="{{ old('name', $menu->name) }}">
            @error('name')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="category">Kategori <span style="color: red;">*</span></label>
            <select id="category" name="category" required>
                <option value="">Pilih Kategori</option>
                <option value="Kopi" {{ old('category', $menu->category) == 'Kopi' ? 'selected' : '' }}>Kopi</option>
                <option value="Minuman Dingin" {{ old('category', $menu->category) == 'Minuman Dingin' ? 'selected' : '' }}>Minuman Dingin</option>
                <option value="Makanan" {{ old('category', $menu->category) == 'Makanan' ? 'selected' : '' }}>Makanan</option>
            </select>
            @error('category')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="description">Deskripsi</label>
            <textarea id="description" name="description" placeholder="Masukkan deskripsi menu...">{{ old('description', $menu->description) }}</textarea>
            @error('description')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="price">Harga (Rp) <span style="color: red;">*</span></label>
                <input type="number" id="price" name="price" required min="0" placeholder="25000" value="{{ old('price', $menu->price) }}">
                @error('price')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="stok">Stok <span style="color: red;">*</span></label>
                <input type="number" id="stok" name="stok" required min="0" placeholder="50" value="{{ old('stok', $menu->stok) }}">
                @error('stok')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-submit">💾 Simpan Perubahan</button>
            <a href="/admin/menu" class="btn-cancel">← Kembali</a>
        </div>
    </form>
</div>

@endsection
