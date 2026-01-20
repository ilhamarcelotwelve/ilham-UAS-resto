@extends('layouts.app')

@section('title', 'Tentang Kami - Resto Ilham')

@section('content')
    <!-- Hero Section -->
    <div class="hero">
        <div class="container">
            <h1>Tentang Resto Ilham</h1>
            <p>Mengenal lebih jauh tentang cerita dan visi kami</p>
        </div>
    </div>

    <!-- About Content -->
    <section class="section container">
        <div class="about-content">
            <div>
                <h2>Cerita Resto Ilham</h2>
                <p>
                    Resto Ilham dimulai dari sebuah passion sederhana untuk menyajikan makanan terbaik dengan suasana yang nyaman. 
                    Kami percaya bahwa menikmati kopi bukan hanya tentang rasa, tetapi juga tentang pengalaman dan momen 
                    berharga bersama orang-orang terdekat.
                </p>
                <p>
                    Sejak berdiri pada tahun 2020, Resto Ilham telah menjadi tempat favorit bagi para pecinta makanan dan individu 
                    yang mencari suasana santai untuk bekerja atau sekedar berkumpul. Kami terus berinovasi dalam menciptakan 
                    menu terbaru sambil mempertahankan kualitas yang telah dipercaya oleh pelanggan setia kami.
                </p>
            </div>
            <div style="background: linear-gradient(135deg, var(--primary), var(--accent)); border-radius: 8px; height: 300px; display: flex; align-items: center; justify-content: center;">
                <div style="color: white; font-size: 8rem;">☕</div>
            </div>
        </div>
    </section>

    <!-- Visi & Misi -->
    <section class="section" style="background-color: var(--secondary); padding: 4rem 2rem;">
        <div class="container">
            <h2 class="section-title">Visi & Misi Kami</h2>
            <div class="grid">
                <div class="card">
                    <h3 style="color: var(--primary); margin-bottom: 1rem; font-size: 1.5rem;">👁️ Visi</h3>
                    <p>
                        Menjadi tempat nongkrong nomor satu yang dipercaya oleh komunitas, menyajikan kopi berkualitas tinggi 
                        dengan layanan yang excellent dan suasana yang hangat untuk semua kalangan.
                    </p>
                </div>
                <div class="card">
                    <h3 style="color: var(--primary); margin-bottom: 1rem; font-size: 1.5rem;">🎯 Misi</h3>
                    <p>
                        Menghadirkan pengalaman menikmati kopi terbaik, menyediakan menu variatif berkualitas, menciptakan 
                        suasana yang nyaman dan ramah, serta memberikan layanan pelanggan yang memuaskan setiap hari.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Nilai-Nilai Kami -->
    <section class="section container">
        <h2 class="section-title">Nilai-Nilai Kami</h2>
        <div class="grid">
            <div class="card">
                <h3 style="color: var(--primary); margin-bottom: 1rem;">💎 Kualitas</h3>
                <p>
                    Kami berkomitmen menggunakan bahan-bahan terbaik dan proses yang teliti untuk memastikan 
                    setiap produk yang kami sajikan memuaskan.
                </p>
            </div>
            <div class="card">
                <h3 style="color: var(--primary); margin-bottom: 1rem;">🤝 Kejujuran</h3>
                <p>
                    Transparansi dan kejujuran adalah fondasi hubungan kami dengan pelanggan. Kami selalu 
                    memberikan informasi yang akurat tentang produk kami.
                </p>
            </div>
            <div class="card">
                <h3 style="color: var(--primary); margin-bottom: 1rem;">❤️ Kepedulian</h3>
                <p>
                    Kami peduli dengan kepuasan pelanggan dan terus mendengarkan masukan untuk memberikan 
                    layanan yang lebih baik setiap harinya.
                </p>
            </div>
            <div class="card">
                <h3 style="color: var(--primary); margin-bottom: 1rem;">🌱 Inovasi</h3>
                <p>
                    Kami tidak pernah berhenti berinovasi untuk menghadirkan menu dan pengalaman baru 
                    yang membuat pelanggan selalu merasa tertarik kembali.
                </p>
            </div>
        </div>
    </section>

    <!-- Tim Kami -->
    <section class="section" style="background-color: var(--light);">
        <div class="container">
            <h2 class="section-title">Tim Kami</h2>
            <p style="text-align: center; margin-bottom: 3rem; color: #666; max-width: 700px; margin-left: auto; margin-right: auto;">
                Kami memiliki tim yang passionate dan profesional, siap memberikan pelayanan terbaik untuk 
                memastikan pengalaman Anda di Resto Ilham selalu menyenangkan.
            </p>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem;">
                <div class="card" style="text-align: center;">
                    <div style="width: 100%; height: 150px; background: linear-gradient(135deg, var(--primary), var(--accent)); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem; margin-bottom: 1rem;">👨‍💼</div>
                    <h4 style="color: var(--primary); margin-bottom: 0.5rem;">Budi Santoso</h4>
                    <p style="color: #666; font-size: 0.9rem;">Pemilik & Founder</p>
                </div>
                <div class="card" style="text-align: center;">
                    <div style="width: 100%; height: 150px; background: linear-gradient(135deg, var(--primary), var(--accent)); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem; margin-bottom: 1rem;">👩‍🍳</div>
                    <h4 style="color: var(--primary); margin-bottom: 0.5rem;">Siti Nurhasanah</h4>
                    <p style="color: #666; font-size: 0.9rem;">Chef & Menu Developer</p>
                </div>
                <div class="card" style="text-align: center;">
                    <div style="width: 100%; height: 150px; background: linear-gradient(135deg, var(--primary), var(--accent)); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem; margin-bottom: 1rem;">☕</div>
                    <h4 style="color: var(--primary); margin-bottom: 0.5rem;">Ahmad Rifai</h4>
                    <p style="color: #666; font-size: 0.9rem;">Barista Profesional</p>
                </div>
                <div class="card" style="text-align: center;">
                    <div style="width: 100%; height: 150px; background: linear-gradient(135deg, var(--primary), var(--accent)); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem; margin-bottom: 1rem;">😊</div>
                    <h4 style="color: var(--primary); margin-bottom: 0.5rem;">Ratna Wijaya</h4>
                    <p style="color: #666; font-size: 0.9rem;">Customer Service</p>
                </div>
            </div>
        </div>
    </section>
@endsection
