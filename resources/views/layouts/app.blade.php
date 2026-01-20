<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Resto Ilham - Tempat Makan Favorit')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700|playfair-display:700" rel="stylesheet" />
    
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body { font-family: 'Inter', sans-serif; line-height: 1.6; color: #333; }
            html { scroll-behavior: smooth; }
        </style>
    @endif
    
    <style>
        :root {
            --primary: #8B4513;
            --primary-light: #A0522D;
            --secondary: #F4E4C1;
            --accent: #D2691E;
            --dark: #2c2c2c;
            --light: #f8f8f8;
        }

        body {
            background-color: var(--light);
            color: var(--dark);
        }

        .navbar {
            background-color: var(--primary);
            padding: 1rem 2rem;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .navbar a {
            color: white;
            text-decoration: none;
            margin: 0 1.5rem;
            font-weight: 500;
            transition: color 0.3s;
        }

        .navbar a:hover {
            color: var(--secondary);
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--secondary);
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        .nav-auth {
            display: flex;
            gap: 1rem;
            align-items: center;
            margin-left: 2rem;
            padding-left: 2rem;
            border-left: 1px solid rgba(255,255,255,0.3);
        }

        .nav-auth a {
            margin: 0;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            transition: all 0.3s;
        }

        .nav-auth .btn-login {
            background-color: transparent;
            border: 2px solid white;
            font-weight: 600;
        }

        .nav-auth .btn-login:hover {
            background-color: white;
            color: var(--primary);
        }

        .nav-auth .btn-register {
            background-color: var(--accent);
            color: white;
            font-weight: 600;
        }

        .nav-auth .btn-register:hover {
            background-color: white;
            color: var(--primary);
        }

        .nav-profile {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .nav-profile .user-name {
            color: var(--secondary);
            font-weight: 600;
        }

        .nav-profile-menu {
            position: relative;
        }

        .profile-dropdown {
            display: none;
            position: absolute;
            top: 100%;
            right: 0;
            background-color: white;
            color: var(--dark);
            border-radius: 5px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            min-width: 200px;
            margin-top: 0.5rem;
            z-index: 1000;
        }

        .profile-dropdown a {
            display: block;
            padding: 1rem;
            color: var(--dark);
            text-decoration: none;
            font-weight: 500;
            margin: 0;
            transition: background-color 0.3s;
        }

        .profile-dropdown a:first-child {
            border-top-left-radius: 5px;
            border-top-right-radius: 5px;
        }

        .profile-dropdown a:last-child {
            border-bottom-left-radius: 5px;
            border-bottom-right-radius: 5px;
        }

        .profile-dropdown a:hover {
            background-color: var(--secondary);
            color: var(--primary);
        }

        .profile-dropdown a.logout {
            color: #e74c3c;
        }

        .profile-dropdown a.logout:hover {
            background-color: #ffe0e0;
        }

        .profile-btn {
            background-color: var(--accent);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            border: none;
            transition: all 0.3s;
            margin: 0;
        }

        .profile-btn:hover {
            background-color: white;
            color: var(--primary);
        }

        .hero {
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            color: white;
            padding: 6rem 2rem;
            text-align: center;
            margin-bottom: 4rem;
        }

        .hero h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
            font-family: 'Playfair Display', serif;
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
        }

        .btn {
            display: inline-block;
            padding: 0.8rem 2rem;
            background-color: var(--accent);
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
            font-size: 1rem;
        }

        .btn:hover {
            background-color: var(--primary);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .btn-secondary {
            background-color: var(--secondary);
            color: var(--primary);
        }

        .btn-secondary:hover {
            background-color: white;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .section {
            padding: 4rem 0;
        }

        .section-title {
            font-size: 2.5rem;
            font-family: 'Playfair Display', serif;
            text-align: center;
            margin-bottom: 3rem;
            color: var(--primary);
        }

        .card {
            background: white;
            border-radius: 8px;
            padding: 2rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .menu-item {
            text-align: center;
        }

        .menu-item h3 {
            font-size: 1.3rem;
            margin: 1rem 0 0.5rem;
            color: var(--primary);
        }

        .menu-item .price {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--accent);
            margin: 0.5rem 0;
        }

        .menu-item .description {
            color: #666;
            font-size: 0.9rem;
        }

        .menu-item img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
        }

        footer {
            background-color: var(--primary);
            color: white;
            padding: 3rem 2rem;
            text-align: center;
            margin-top: 4rem;
        }

        footer a {
            color: var(--secondary);
            text-decoration: none;
        }

        footer a:hover {
            text-decoration: underline;
        }

        .contact-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin: 2rem 0;
        }

        .contact-item {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .contact-item h3 {
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--primary);
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: 'Inter', sans-serif;
            font-size: 1rem;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }

        .about-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
        }

        .about-content h2 {
            font-size: 2rem;
            color: var(--primary);
            margin-bottom: 1.5rem;
        }

        .about-content p {
            margin-bottom: 1rem;
            line-height: 1.8;
            color: #555;
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 1rem;
            }

            .nav-container {
                flex-direction: column;
                gap: 1rem;
            }

            .nav-links {
                display: flex;
                flex-direction: column;
                gap: 0.5rem;
                width: 100%;
            }

            .nav-links a {
                margin: 0;
                padding: 0.5rem 0.5rem;
            }

            .nav-auth {
                width: 100%;
                margin-left: 0;
                padding-left: 0;
                border-left: none;
                gap: 0.5rem;
            }

            .nav-auth a {
                margin: 0;
                flex: 1;
                text-align: center;
            }

            .profile-dropdown {
                right: auto;
                left: 0;
            }

            .hero h1 {
                font-size: 2rem;
            }

            .hero p {
                font-size: 1rem;
            }

            .section-title {
                font-size: 2rem;
            }

            .about-content {
                grid-template-columns: 1fr;
            }

            .grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="/" class="logo">🍽️ Resto Ilham</a>
            <div class="nav-links">
                <a href="/">Beranda</a>
                <a href="/menu">Menu</a>
                <a href="/tentang">Tentang</a>
                <a href="/kontak">Kontak</a>
                <a href="/order" style="background-color: var(--accent); padding: 0.5rem 1rem; border-radius: 5px;">📋 Pesan</a>

                <!-- Auth Links -->
                @if (session('customer_id'))
                    <!-- Logged In User -->
                    <div class="nav-auth nav-profile">
                        <span class="user-name">👤 {{ session('customer_name') }}</span>
                        <div class="nav-profile-menu">
                            <button class="profile-btn" onclick="toggleProfileMenu()">⚙️ Menu</button>
                            <div class="profile-dropdown" id="profileDropdown">
                                <a href="/customer/profile">👤 Profil</a>
                                <a href="/customer/edit-profile">✏️ Edit Profil</a>
                                <a href="/customer/order-history">📦 Pesanan Saya</a>
                                <a href="/customer/change-password">🔒 Ganti Password</a>
                                <hr style="margin: 0.5rem 0; border: none; border-top: 1px solid #eee;">
                                <a href="/customer/logout" class="logout">🚪 Logout</a>
                            </div>
                        </div>
                    </div>
                @else
                    <!-- Guest User -->
                    <div class="nav-auth">
                        <a href="/customer/login" class="btn-login">Login</a>
                        <a href="/customer/register" class="btn-register">Daftar</a>
                    </div>
                @endif
            </div>
        </div>
    </nav>

    <script>
        function toggleProfileMenu() {
            const dropdown = document.getElementById('profileDropdown');
            if (dropdown.style.display === 'block') {
                dropdown.style.display = 'none';
            } else {
                dropdown.style.display = 'block';
            }
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('profileDropdown');
            const profileMenu = document.querySelector('.nav-profile-menu');
            if (dropdown && profileMenu && !profileMenu.contains(event.target)) {
                dropdown.style.display = 'none';
            }
        });
    </script>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer>
        <div class="container">
            <h3>Resto Ilham - Tempat Makan Favorit</h3>
            <p style="margin-top: 1rem; color: rgba(255,255,255,0.8);">
                Nikmati kopi terbaik dan suasana santai bersama kami.
            </p>
            <p style="margin-top: 2rem; border-top: 1px solid rgba(255,255,255,0.3); padding-top: 1.5rem; color: rgba(255,255,255,0.8);">
                © 2024 Resto Ilham. Semua Hak Dilindungi.
            </p>
        </div>
    </footer>
</body>
</html>
