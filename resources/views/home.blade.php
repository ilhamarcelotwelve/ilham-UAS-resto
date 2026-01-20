@extends('layouts.app')

@section('title', 'Beranda - Resto Ilham')

@section('content')
    <!-- Hero Section -->
    <div class="hero">
        <div class="container">
            <h1>Selamat Datang di Resto Ilham</h1>
            <p>Tempat terbaik untuk menikmati kopi premium dan suasana santai</p>
            <a href="/order" class="btn">📋 Pesan Sekarang</a>
        </div>
    </div>

    <!-- Tentang Singkat -->
    <section class="section container">
        <h2 class="section-title">Mengapa Memilih Kami?</h2>
        <div class="grid">
            <div class="card">
                <h3 style="color: var(--primary); margin-bottom: 1rem; font-size: 1.5rem;">☕ Kopi Premium</h3>
                <p>Kami menyajikan kopi pilihan dari berbagai daerah dengan kualitas terbaik dan proses roasting yang sempurna.</p>
            </div>
            <div class="card">
                <h3 style="color: var(--primary); margin-bottom: 1rem; font-size: 1.5rem;">🏡 Suasana Nyaman</h3>
                <p>Nikmati suasana hangat dan santai yang sempurna untuk bekerja, belajar, atau sekedar berkumpul dengan teman.</p>
            </div>
            <div class="card">
                <h3 style="color: var(--primary); margin-bottom: 1rem; font-size: 1.5rem;">👥 Pelayanan Terbaik</h3>
                <p>Tim kami yang ramah dan profesional siap memberikan pengalaman berbelanja yang tak terlupakan.</p>
            </div>
            <div class="card">
                <h3 style="color: var(--primary); margin-bottom: 1rem; font-size: 1.5rem;">🍰 Menu Variatif</h3>
                <p>Selain kopi, kami juga menyediakan berbagai camilan dan makanan ringan yang lezat dan mengenyangkan.</p>
            </div>
        </div>
    </section>

    <!-- Menu Highlights -->
    <section class="section" style="background-color: var(--secondary); padding: 4rem 2rem;">
        <div class="container">
            <h2 class="section-title">Menu Unggulan Kami</h2>
            <div class="grid">
                <div class="card menu-item">
                    <div style="width: 100%; height: 200px; background: linear-gradient(135deg, var(--primary), var(--accent)); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">☕</div>
                    <h3>Espresso</h3>
                    <p class="price">Rp 18.000</p>
                    <p class="description">Kopi murni tanpa campuran, kaya rasa dan aroma</p>
                </div>
                <div class="card menu-item">
                    <div style="width: 100%; height: 200px; background: linear-gradient(135deg, var(--primary), var(--accent)); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">🥛</div>
                    <h3>Cappuccino</h3>
                    <p class="price">Rp 22.000</p>
                    <p class="description">Kopi dengan susu lembut dan crema yang sempurna</p>
                </div>
                <div class="card menu-item">
                    <div style="width: 100%; height: 200px; background: linear-gradient(135deg, var(--primary), var(--accent)); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">🍨</div>
                    <h3>Iced Latte</h3>
                    <p class="price">Rp 20.000</p>
                    <p class="description">Kopi segar dengan es dan susu yang menyegarkan</p>
                </div>
                <div class="card menu-item">
                    <div style="width: 100%; height: 200px; background: linear-gradient(135deg, var(--primary), var(--accent)); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">🥐</div>
                    <h3>Croissant</h3>
                    <p class="price">Rp 25.000</p>
                    <p class="description">Pastry lezat yang cocok menemani minum kopi Anda</p>
                </div>
            </div>
            <div style="text-align: center;">
                <a href="/menu" class="btn">Lihat Semua Menu</a>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="section container">
        <div class="card" style="background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%); color: white; text-align: center;">
            <h2 style="font-size: 2rem; margin-bottom: 1rem; color: white;">Kunjungi Kami Hari Ini</h2>
            <p style="font-size: 1.1rem; margin-bottom: 2rem; color: rgba(255,255,255,0.9);">
                Rasakan pengalaman makan yang tak terlupakan di Resto Ilham kesayangan Anda.
            </p>
            <a href="/kontak" class="btn btn-secondary">Hubungi Kami</a>
        </div>
    </section>
@endsection
