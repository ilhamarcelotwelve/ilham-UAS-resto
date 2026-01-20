@extends('layouts.app')

@section('title', 'Menu - Resto Ilham')

@section('content')
    <!-- Hero Section -->
    <div class="hero">
        <div class="container">
            <h1>Menu Kami</h1>
            <p>Nikmati berbagai pilihan kopi dan makanan terbaik kami</p>
        </div>
    </div>

    <!-- Menu Section -->
    <section class="section container">
        <!-- Kopi -->
        <h2 class="section-title">☕ Kopi Favorit</h2>
        <div class="grid">
            <div class="card menu-item">
                <div style="width: 100%; height: 200px; background: linear-gradient(135deg, #8B4513, #D2691E); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">☕</div>
                <h3>Espresso</h3>
                <p class="price">Rp 18.000</p>
                <p class="description">Kopi murni tanpa campuran, kaya rasa dan aroma yang kuat</p>
            </div>
            <div class="card menu-item">
                <div style="width: 100%; height: 200px; background: linear-gradient(135deg, #8B4513, #D2691E); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">☕</div>
                <h3>Americano</h3>
                <p class="price">Rp 16.000</p>
                <p class="description">Espresso dengan tambahan air panas, rasa yang smooth</p>
            </div>
            <div class="card menu-item">
                <div style="width: 100%; height: 200px; background: linear-gradient(135deg, #8B4513, #D2691E); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">☕</div>
                <h3>Cappuccino</h3>
                <p class="price">Rp 22.000</p>
                <p class="description">Kopi dengan susu lembut dan crema yang sempurna</p>
            </div>
            <div class="card menu-item">
                <div style="width: 100%; height: 200px; background: linear-gradient(135deg, #8B4513, #D2691E); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">☕</div>
                <h3>Latte</h3>
                <p class="price">Rp 20.000</p>
                <p class="description">Kopi dengan dominasi susu, rasa lembut dan creamy</p>
            </div>
            <div class="card menu-item">
                <div style="width: 100%; height: 200px; background: linear-gradient(135deg, #8B4513, #D2691E); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">☕</div>
                <h3>Macchiato</h3>
                <p class="price">Rp 19.000</p>
                <p class="description">Espresso dengan tanda susu, kombinasi sempurna</p>
            </div>
            <div class="card menu-item">
                <div style="width: 100%; height: 200px; background: linear-gradient(135deg, #8B4513, #D2691E); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">☕</div>
                <h3>Mocha</h3>
                <p class="price">Rp 24.000</p>
                <p class="description">Perpaduan kopi dan coklat, nikmat dan melezatkan</p>
            </div>
        </div>

        <!-- Minuman Dingin -->
        <h2 class="section-title" style="margin-top: 3rem;">🧊 Minuman Dingin</h2>
        <div class="grid">
            <div class="card menu-item">
                <div style="width: 100%; height: 200px; background: linear-gradient(135deg, #4A90E2, #357ABD); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">🍨</div>
                <h3>Iced Espresso</h3>
                <p class="price">Rp 18.000</p>
                <p class="description">Espresso dingin yang menyegarkan</p>
            </div>
            <div class="card menu-item">
                <div style="width: 100%; height: 200px; background: linear-gradient(135deg, #4A90E2, #357ABD); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">🍨</div>
                <h3>Iced Latte</h3>
                <p class="price">Rp 20.000</p>
                <p class="description">Kopi segar dengan es dan susu yang menyegarkan</p>
            </div>
            <div class="card menu-item">
                <div style="width: 100%; height: 200px; background: linear-gradient(135deg, #4A90E2, #357ABD); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">🍨</div>
                <h3>Iced Cappuccino</h3>
                <p class="price">Rp 22.000</p>
                <p class="description">Cappuccino dingin yang sempurna di siang hari</p>
            </div>
            <div class="card menu-item">
                <div style="width: 100%; height: 200px; background: linear-gradient(135deg, #4A90E2, #357ABD); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">🍨</div>
                <h3>Iced Mocha</h3>
                <p class="price">Rp 24.000</p>
                <p class="description">Mocha dingin dengan es batu</p>
            </div>
            <div class="card menu-item">
                <div style="width: 100%; height: 200px; background: linear-gradient(135deg, #4A90E2, #357ABD); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">🍨</div>
                <h3>Cold Brew</h3>
                <p class="price">Rp 21.000</p>
                <p class="description">Kopi dingin hasil perendaman lama, rasa smooth</p>
            </div>
            <div class="card menu-item">
                <div style="width: 100%; height: 200px; background: linear-gradient(135deg, #4A90E2, #357ABD); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">🍨</div>
                <h3>Es Kopi Susu</h3>
                <p class="price">Rp 19.000</p>
                <p class="description">Minuman tradisional yang nikmat dan menyegarkan</p>
            </div>
        </div>

        <!-- Makanan -->
        <h2 class="section-title" style="margin-top: 3rem;">🍰 Makanan & Camilan</h2>
        <div class="grid">
            <div class="card menu-item">
                <div style="width: 100%; height: 200px; background: linear-gradient(135deg, #F4A460, #D2691E); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">🥐</div>
                <h3>Croissant</h3>
                <p class="price">Rp 25.000</p>
                <p class="description">Pastry lezat yang cocok menemani minum kopi</p>
            </div>
            <div class="card menu-item">
                <div style="width: 100%; height: 200px; background: linear-gradient(135deg, #F4A460, #D2691E); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">🍪</div>
                <h3>Cookie</h3>
                <p class="price">Rp 15.000</p>
                <p class="description">Kue kering yang renyah dan lezat</p>
            </div>
            <div class="card menu-item">
                <div style="width: 100%; height: 200px; background: linear-gradient(135deg, #F4A460, #D2691E); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">🧁</div>
                <h3>Cupcake</h3>
                <p class="price">Rp 28.000</p>
                <p class="description">Kue cup dengan berbagai rasa pilihan</p>
            </div>
            <div class="card menu-item">
                <div style="width: 100%; height: 200px; background: linear-gradient(135deg, #F4A460, #D2691E); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">🥙</div>
                <h3>Sandwich</h3>
                <p class="price">Rp 35.000</p>
                <p class="description">Sandwich lezat dengan isian pilihan</p>
            </div>
            <div class="card menu-item">
                <div style="width: 100%; height: 200px; background: linear-gradient(135deg, #F4A460, #D2691E); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">🧀</div>
                <h3>Cheese Cake</h3>
                <p class="price">Rp 40.000</p>
                <p class="description">Kue keju premium yang lumer di lidah</p>
            </div>
            <div class="card menu-item">
                <div style="width: 100%; height: 200px; background: linear-gradient(135deg, #F4A460, #D2691E); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">🥗</div>
                <h3>Salad Segar</h3>
                <p class="price">Rp 32.000</p>
                <p class="description">Salad sayuran segar dengan dressing pilihan</p>
            </div>
        </div>
    </section>
@endsection
