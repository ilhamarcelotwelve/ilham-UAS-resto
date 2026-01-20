@extends('layouts.app')

@section('title', 'Kontak Kami - Resto Ilham')

@section('content')
    <!-- Hero Section -->
    <div class="hero">
        <div class="container">
            <h1>Hubungi Kami</h1>
            <p>Kami siap melayani Anda dengan sepenuh hati</p>
        </div>
    </div>

    <!-- Contact Info -->
    <section class="section container">
        <h2 class="section-title">Informasi Kontak</h2>
        <div class="contact-info">
            <div class="contact-item">
                <h3>📍 Lokasi</h3>
                <p>
                    Jalan Kopi No. 123<br>
                    Kelurahan Kedung Halang<br>
                    Kota Bogor, Jawa Barat 16151<br>
                    Indonesia
                </p>
            </div>
            <div class="contact-item">
                <h3>📞 Hubungi Kami</h3>
                <p>
                    <strong>Telepon:</strong> +62 (251) 123-4567<br>
                    <strong>WhatsApp:</strong> +62 812-3456-7890<br>
                    <strong>Email:</strong> info@resto-ilham.com<br>
                    <strong>Fax:</strong> +62 (251) 765-4321
                </p>
            </div>
            <div class="contact-item">
                <h3>⏰ Jam Operasional</h3>
                <p>
                    <strong>Senin - Jumat:</strong><br>
                    06:00 - 21:00 WIB<br><br>
                    <strong>Sabtu - Minggu:</strong><br>
                    07:00 - 22:00 WIB<br><br>
                    <strong>Hari Libur Nasional:</strong><br>
                    07:00 - 21:00 WIB
                </p>
            </div>
        </div>
    </section>

    <!-- Contact Form -->
    <section class="section" style="background-color: var(--secondary); padding: 4rem 2rem;">
        <div class="container">
            <h2 class="section-title">Kirim Pesan Kami</h2>
            <div style="max-width: 600px; margin: 0 auto; background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                <form action="#" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="name">Nama Lengkap</label>
                        <input type="text" id="name" name="name" required placeholder="Masukkan nama Anda">
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required placeholder="Masukkan email Anda">
                    </div>

                    <div class="form-group">
                        <label for="phone">Nomor Telepon</label>
                        <input type="tel" id="phone" name="phone" placeholder="Masukkan nomor telepon Anda">
                    </div>

                    <div class="form-group">
                        <label for="subject">Subjek</label>
                        <input type="text" id="subject" name="subject" required placeholder="Masukkan subjek pesan">
                    </div>

                    <div class="form-group">
                        <label for="message">Pesan</label>
                        <textarea id="message" name="message" required placeholder="Masukkan pesan Anda di sini..."></textarea>
                    </div>

                    <button type="submit" class="btn" style="width: 100%; background-color: var(--primary); border: none;">
                        Kirim Pesan
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- Google Maps (Optional) -->
    <section class="section container">
        <h2 class="section-title">Temukan Kami di Peta</h2>
        <div style="width: 100%; height: 400px; background-color: #e0e0e0; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #999;">
            <div style="text-align: center;">
                <p style="font-size: 1.2rem; margin-bottom: 1rem;">📍 Lokasi Resto Ilham</p>
                <p>Google Maps dapat ditampilkan di sini dengan menambahkan kode embed</p>
                <p style="font-size: 0.9rem; margin-top: 1rem; color: #bbb;">
                    Silakan gunakan Google Maps API atau iframe untuk menampilkan peta interaktif
                </p>
            </div>
        </div>
    </section>

    <!-- Social Media -->
    <section class="section" style="background-color: var(--light); padding: 4rem 2rem;">
        <div class="container">
            <h2 class="section-title">Ikuti Kami</h2>
            <div style="text-align: center;">
                <p style="margin-bottom: 2rem; color: #666;">Dapatkan update terbaru dan penawaran spesial kami</p>
                <div style="display: flex; justify-content: center; gap: 2rem; flex-wrap: wrap;">
                    <a href="https://facebook.com" style="display: inline-block; padding: 1rem 2rem; background-color: var(--primary); color: white; text-decoration: none; border-radius: 5px; font-weight: 600; transition: all 0.3s;" onmouseover="this.style.backgroundColor='var(--accent)'" onmouseout="this.style.backgroundColor='var(--primary)'">
                        📱 Facebook
                    </a>
                    <a href="https://instagram.com" style="display: inline-block; padding: 1rem 2rem; background-color: var(--primary); color: white; text-decoration: none; border-radius: 5px; font-weight: 600; transition: all 0.3s;" onmouseover="this.style.backgroundColor='var(--accent)'" onmouseout="this.style.backgroundColor='var(--primary)'">
                        📷 Instagram
                    </a>
                    <a href="https://twitter.com" style="display: inline-block; padding: 1rem 2rem; background-color: var(--primary); color: white; text-decoration: none; border-radius: 5px; font-weight: 600; transition: all 0.3s;" onmouseover="this.style.backgroundColor='var(--accent)'" onmouseout="this.style.backgroundColor='var(--primary)'">
                        🐦 Twitter
                    </a>
                    <a href="https://tiktok.com" style="display: inline-block; padding: 1rem 2rem; background-color: var(--primary); color: white; text-decoration: none; border-radius: 5px; font-weight: 600; transition: all 0.3s;" onmouseover="this.style.backgroundColor='var(--accent)'" onmouseout="this.style.backgroundColor='var(--primary)'">
                        🎵 TikTok
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
